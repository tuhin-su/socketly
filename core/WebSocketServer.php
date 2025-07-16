<?php

namespace core;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Throwable;

class WebSocketServer implements MessageComponentInterface
{
    protected \SplObjectStorage $clients;

    public function __construct()
    {
        $this->clients = new \SplObjectStorage();
        $this->log("WebSocketServer initialized");
    }

    public function onOpen(ConnectionInterface $conn): void
    {
        $this->clients->attach($conn, []); // session starts empty
        $this->log("New connection: {$conn->resourceId}");
    }

    public function onClose(ConnectionInterface $conn): void
    {
        $this->clients->detach($conn);
        $this->log("Connection closed: {$conn->resourceId}");
    }

    public function onError(ConnectionInterface $conn, \Exception $e): void
    {
        $this->log("Error: " . $e->getMessage());
        $conn->close();
    }

    public function onMessage(ConnectionInterface $from, $msg): void
    {
        $this->log("Message from {$from->resourceId}");

        $response = ['success' => false];

        try {
            $payload = json_decode($msg, true);

            if (!isset($payload['cmd'], $payload['data']) || !is_array($payload['data'])) {
                throw new \Exception("Invalid payload: 'cmd' and 'data' required");
            }

            [$handler, $method] = explode('.', $payload['cmd']);
            $className = "Handlers\\" . ucfirst($handler) . "Handler";

            if (!class_exists($className)) {
                throw new \Exception("Handler class '$className' not found");
            }

            // 🔒 Check authentication
            $isAuthenticated = $this->get($from, '_authenticated') === true;

            $publicCommands = [];
            if (property_exists($className, 'public')) {
                $publicCommands = $className::$public ?? [];
            }

            if (!$isAuthenticated && !in_array($method, $publicCommands)) {
                throw new \Exception("Authentication required to call '$payload[cmd]'");
            }

            // 🧠 Create handler instance
            $instance = new $className($from);
            $instance->server = $this;

            if (!method_exists($instance, $method)) {
                throw new \Exception("Method '$method' not found in handler '$className'");
            }

            // ✅ Auto-bind parameters with reflection
            $reflection = new \ReflectionMethod($instance, $method);
            $args = [];
            $missing = [];

            foreach ($reflection->getParameters() as $param) {
                $name = $param->getName();

                if (array_key_exists($name, $payload['data'])) {
                    $args[] = $payload['data'][$name];
                } elseif ($param->isDefaultValueAvailable()) {
                    $args[] = $param->getDefaultValue();
                } else {
                    $missing[] = $name;
                }
            }

            if (!empty($missing)) {
                throw new \Exception("Missing required parameter(s): " . implode(', ', $missing));
            }

            $result = $reflection->invokeArgs($instance, $args);
            $response = ['success' => true, 'data' => $result];
        } catch (Throwable $e) {
            $response['error'] = $e->getMessage();
            $this->log("Exception: " . $e->getMessage());
        }

        $from->send(json_encode($response));
    }

    public function set(ConnectionInterface $conn, string $key, mixed $value): void
    {
        $session = $this->clients[$conn] ?? [];
        $session[$key] = $value;
        $this->clients[$conn] = $session;
    }

    public function get(ConnectionInterface $conn, string $key): mixed
    {
        return $this->getNestedValue($this->clients[$conn] ?? [], $key);
    }

    public function send(ConnectionInterface $conn, array $data): void
    {
        $conn->send(json_encode($data));
    }

    public function sendOther(ConnectionInterface $exclude, array $data): void
    {
        foreach ($this->clients as $client) {
            if ($client !== $exclude) {
                $client->send(json_encode($data));
            }
        }
    }

    public function sendByCondition(array $data, array $conditions, string $mode = 'all'): void
    {
        foreach ($this->clients as $client) {
            $session = $this->clients[$client] ?? [];

            $matches = 0;
            foreach ($conditions as $key => $value) {
                $actual = $this->getNestedValue($session, $key);
                if ($actual === $value) {
                    $matches++;
                }
            }

            $send = $mode === 'any' ? $matches > 0 : $matches === count($conditions);
            if ($send) {
                $client->send(json_encode($data));
            }
        }
    }

    private function getNestedValue(array $array, string $key): mixed
    {
        $keys = explode('.', $key);
        $value = $array;

        foreach ($keys as $k) {
            if (!is_array($value) || !array_key_exists($k, $value)) {
                return null;
            }
            $value = $value[$k];
        }

        return $value;
    }

    protected function log(string $message): void
    {
        $time = date('Y-m-d H:i:s');
        echo "[WebSocketServer][$time] $message\n";
    }
}
