<?php
require __DIR__ . '/vendor/autoload.php';
// require __DIR__ . '/autoload.php';

use Ratchet\Http\HttpServer;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use core\WebSocketServer;

$server = IoServer::factory(
    new HttpServer(new WsServer(new WebSocketServer())),
    8080
);

echo "✅ WebSocket running at ws://localhost:8080\n";
$server->run();
