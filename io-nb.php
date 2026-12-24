<?php

$streamList = [
    fopen('file.txt', 'r'),
    fopen('file2.txt', 'r'),
];

foreach ($streamList as $stream) {
    stream_set_blocking($stream, false);
}

do {
    $copyReadStream = $streamList;
    $numberOfStreams = stream_select($copyReadStream, $writeStreams, $exceptStreams, 0, 200000);

    if ($numberOfStreams === false) {
        fwrite(STDERR, "stream_select falhou\n");
        break;
    }

    if ($numberOfStreams > 0) {
        foreach ($copyReadStream as $key => $stream) {
            echo fgets($stream) . PHP_EOL;
            unset($streamList[$key]);
        }
    }

} while (!empty($streamList));