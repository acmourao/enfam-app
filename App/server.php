<?php

use Swoole\Http\Request;
use Swoole\Http\Response;
use Swoole\Http\Server;

class ServidorWeb {
    private Server $server;
    private int $count = 0;

    public function __construct(string $host, int $port)
    {
        $this->server = new Server($host, $port);
        $this->server->on('request', [$this, 'handleRequest']);
    }

    public function start(): void
    {
        $this->server->start();
    }

    public function handleRequest(Request $request, Response $response): void
    {
        $this->count++;
        $response->header('Content-Type', 'text/plain');
        $response->end("Hello, OpenSwoole! Request #{$this->count}");
    }
}

$server = new ServidorWeb('127.0.0.1', 8083);

$server->start();
