<?php

require_once 'vendor/autoload.php';
require_once 'Chat.php';

use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use Ratchet\Server\IoServer;

$chatComponent = new Chat();

$server = IoServer::factory(
    new HttpServer(
        new WsServer($chatComponent)
    ),
    8003
);

$server->run();
