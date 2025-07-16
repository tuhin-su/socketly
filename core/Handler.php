<?php
namespace core;

use Ratchet\ConnectionInterface;

abstract class Handler {
    protected $conn;

    public function __construct(ConnectionInterface $conn) {
        $this->conn = $conn;
    }
}
