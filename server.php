<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/env.php';
loadEnv();
use Ratchet\Http\HttpServer;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use core\WebSocketServer;

$server = IoServer::factory(
    new HttpServer(new WsServer(new WebSocketServer())),
    getenv('PORT', 8080)
);

echo "✅ WebSocket running at ws://localhost:" . getenv('PORT', 8080) . "/\n";
$server->run();
