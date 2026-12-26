<?php

require_once 'vendor/autoload.php';

use React\EventLoop\Loop;

$server = stream_socket_server('tcp://localhost:8002');
stream_set_blocking($server, false);

$loop = Loop::get();

$loop->addReadStream($server, function ($stream) {
    $connection = stream_socket_accept($stream);
    
    $wait = rand(1, 5);
    
    Loop::addTimer($wait, function () use ($connection, $wait) {
        fwrite($connection, "Resposta do socket após $wait segundos.");
        fclose($connection);
    });
});

$loop->run();
