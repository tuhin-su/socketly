<?php
namespace App\Handler;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use App\App;

class WebSocketHandler implements MessageComponentInterface {
    protected \SplObjectStorage $clients;
    protected App $app;

    public function __construct() {
        $this->clients = new \SplObjectStorage;
        $this->app = new App($this);
    }

    public function onOpen(ConnectionInterface $conn) {
        $this->clients->attach($conn);
        echo "New connection: {$conn->resourceId}\n";
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        $request = json_decode($msg, true);
        $response = $this->app->handle($request, $from);
        $from->send(json_encode($response));
    }

    public function onClose(ConnectionInterface $conn) {
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        $conn->close();
    }

    // ✅ Set key-value for a specific WebSocket connection
    public function set(ConnectionInterface $conn, string $key, mixed $value): void {
        $conn->$key = $value;
    }

    // ✅ Get a key from a specific WebSocket connection
    public function get(ConnectionInterface $conn, string $key, mixed $default = null): mixed {
        return $conn->$key ?? $default;
    }

    // ✅ Broadcast to all or filtered WebSocket connections
    public function broadcast(string $message, ?string $key = null, mixed $value = null): void {
        foreach ($this->clients as $client) {
            if ($key === null || (isset($client->$key) && $client->$key === $value)) {
                $client->send($message);
            }
        }
    }

    // ✅ Get all current clients
    public function getClients(): \SplObjectStorage {
        return $this->clients;
    }
}
