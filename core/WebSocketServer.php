<?php
namespace core;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Throwable;

class WebSocketServer implements MessageComponentInterface {
    protected \SplObjectStorage $clients;

    public function __construct() {
        $this->clients = new \SplObjectStorage();
        echo "WebSocketServer initialized\n";
    }

    public function onOpen(ConnectionInterface $conn): void {
        $this->clients->attach($conn, []); // Start with empty session
        echo "New connection: {$conn->resourceId}\n";
    }

    public function onClose(ConnectionInterface $conn): void {
        $this->clients->detach($conn);
        echo "Connection closed: {$conn->resourceId}\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e): void {
        echo "Error: " . $e->getMessage() . "\n";
        $conn->close();
    }

    public function onMessage(ConnectionInterface $from, $msg): void {
        echo "Message from {$from->resourceId}: $msg\n";

        $response = ['success' => false];

        try {
            $payload = json_decode($msg, true);

            if (!isset($payload['cmd'], $payload['data'])) {
                throw new \Exception("Invalid payload: 'cmd' and 'data' required");
            }

            [$handler, $method] = explode('.', $payload['cmd']);
            $className = "Handlers\\" . ucfirst($handler) . "Handler";

            if (!class_exists($className)) {
                throw new \Exception("Handler class '$className' not found");
            }

            $instance = new $className($from);
            $instance->server = $this; // Inject server into handler

            if (!method_exists($instance, $method)) {
                throw new \Exception("Method '$method' not found in handler '$className'");
            }

            $result = $instance->$method($payload['data']);
            $response = ['success' => true, 'data' => $result];

        } catch (Throwable $e) {
            $response['error'] = $e->getMessage();
        }

        $from->send(json_encode($response));
    }

    // ✅ Store session value (can be array or object)
    public function set(ConnectionInterface $conn, string $key, mixed $value): void {
        $session = $this->clients[$conn] ?? [];
        $session[$key] = $value;
        $this->clients[$conn] = $session;
    }

    // ✅ Retrieve session value
    public function get(ConnectionInterface $conn, string $key): mixed {
        return $this->getNestedValue($this->clients[$conn] ?? [], $key);
    }

    // ✅ Send message to current connection
    public function send(ConnectionInterface $conn, array $data): void {
        $conn->send(json_encode($data));
    }

    // ✅ Send message to all clients except one
    public function sendOther(ConnectionInterface $exclude, array $data): void {
        foreach ($this->clients as $client) {
            if ($client !== $exclude) {
                $client->send(json_encode($data));
            }
        }
    }

    // ✅ Send to clients whose session variables match given conditions
    public function sendByCondition(array $data, array $conditions, string $mode = 'all'): void {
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

    // ✅ Support dot.notation for nested session values (e.g., 'user.role')
    private function getNestedValue(array $array, string $key): mixed {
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
}
