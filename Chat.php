<?php

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class Chat implements MessageComponentInterface {
    private SplObjectStorage $connections;

    public function __construct() {
        $this->connections = new SplObjectStorage();
    }

    public function onOpen(ConnectionInterface $conn) {
        echo "Nova conexão! ({$conn->resourceId})\n";
        $this->connections->attach($conn);
    }

    public function onMessage(ConnectionInterface $from, $msg) {
        foreach ($this->connections as $connection) {
            if ($connection !== $from) {
                $connection->send((string) $msg);
            }
        }
    }

    public function onClose(ConnectionInterface $conn) {
        echo "Conexão {$conn->resourceId} foi fechada\n";
        $this->connections->detach($conn);
    }

    public function onError(ConnectionInterface $conn, Exception $e) {
        echo "Erro: {$e->getMessage()}\n";
    }
}
