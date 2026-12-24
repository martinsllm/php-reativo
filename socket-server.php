<?php

$socket = stream_socket_server('tcp://localhost:8002');

while (true) {
    $connection = stream_socket_accept($socket);

    $wait = rand(1, 5);
    sleep($wait);

    fwrite($connection, "Resposta do socket após $wait segundos.");
    fclose($connection);
}
