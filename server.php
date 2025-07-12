<?php
require __DIR__ . '/vendor/autoload.php';

use Ratchet\Server\IoServer;
use App\Handler\WebSocketHandler;

$server = IoServer::factory(
    new WebSocketHandler(),
    8080
);

echo "WebSocket API Server running at ws://localhost:8080\n";
$server->run();
