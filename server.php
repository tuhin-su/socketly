<?php
require __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/config/env.php';
loadEnv();

use Ratchet\Http\HttpServer;
use Ratchet\Server\IoServer;
use Ratchet\WebSocket\WsServer;
use core\WebSocketServer;

$port = getenv('PORT') ?: 8080;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new WebSocketServer()
        )
    ),
    $port
);

echo "✅ WebSocket running at http://0.0.0.0:$port/ws\n";
$server->run();
