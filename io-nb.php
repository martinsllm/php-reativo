<?php

require_once 'vendor/autoload.php';

use React\EventLoop\Loop;

$loop = Loop::get();

$streamList = [
    stream_socket_client('tcp://localhost:8001'),
    stream_socket_client('tcp://localhost:8002'),
    fopen('file.txt', 'r'),
    fopen('file2.txt', 'r'),
];

fwrite($streamList[0], 'GET /http-server.php HTTP/1.1' . PHP_EOL . PHP_EOL);

foreach ($streamList as $stream) {
    stream_set_blocking($stream, false);

    $loop->addReadStream($stream, function ($stream) use ($loop) {
        $content = stream_get_contents($stream);
        $positionEndHttpHeader = strpos($content, "\r\n\r\n");

        if ($positionEndHttpHeader !== false) {
            echo substr($content, $positionEndHttpHeader + 4) . PHP_EOL;
        } else {
            echo $content . PHP_EOL;
        }
        $loop->removeReadStream($stream);
        fclose($stream);
    });
}

$loop->run();