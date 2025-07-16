<?php

namespace core;

use Ratchet\ConnectionInterface;
use core\WebSocketServer;

abstract class Handler
{
    protected ConnectionInterface $conn;
    public WebSocketServer $server; // <-- Add this!

    public function __construct(ConnectionInterface $conn)
    {
        $this->conn = $conn;
    }

    // Convenience wrappers so child classes can call directly
    public function send(array $data): void
    {
        $this->server->send($this->conn, $data);
    }

    public function sendOther(array $data): void
    {
        $this->server->sendOther($this->conn, $data);
    }

    public function sendByCondition(array $data, array $conditions, string $mode = 'all'): void
    {
        $this->server->sendByCondition($data, $conditions, $mode);
    }

    public function setSession(string $key, mixed $value): void
    {
        $this->server->set($this->conn, $key, $value);
    }

    public function getSession(string $key): mixed
    {
        return $this->server->get($this->conn, $key);
    }
}
