<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Swoole\Http\Request;
use Swoole\Http\Response;
use Swoole\Http\Server;

class ServidorWeb
{
    private Server $server;

    public function __construct(string $host, int $port)
    {
        $this->server = new Server($host, $port);
        $this->server->on('request', [$this, 'handleRequest']);
    }

    public function start(): void
    {
        echo "Servidor web iniciado em http://{$this->server->host}:{$this->server->port}\n";
        $this->server->start();
    }

    public function handleRequest(Request $request, Response $response): void
    {
        $this->initializeGlobalsFromRequest($request);

        // $this->startSession();

        ob_start();
        include __DIR__ . '/index.php';
        $content = ob_get_clean();
        $response->header('Content-Type', 'text/html');
        $response->header('Content-Encoding', 'gzip');
        $response->header('Content-Length', strlen(gzencode($content)));
        $response->end(gzencode($content));
        
        session_write_close();
    }

    function initializeGlobalsFromRequest(Request $request)
    {
        $_SERVER = [];
        foreach ($request->server as $key => $value) {
            $_SERVER[strtoupper($key)] = $value;
        }

        $_REQUEST = [];
        $_GET = $request->get ?? [];
        $_POST = $request->post ?? [];
        $_FILES = $request->files ?? [];
        $_COOKIE = $request->cookie ?? [];

        $_REQUEST = array_merge($_GET, $_POST);

        foreach ($request->header as $key => $value) {
            $_SERVER['HTTP_' . strtoupper(str_replace('-', '_', $key))] = $value;
        }

        if (isset($request->header['host'])) {
            $_SERVER['HTTP_HOST'] = $request->header['host'];
        }

        if (isset($request->cookie)) {
            foreach ($request->cookie as $key => $value) {
                $_COOKIE[$key] = $value;
            }
        }
    }

    // function startSession()
    // {
    //     global $redis;
    //     if (!isset($_COOKIE['PHPSESSID'])) {
    //         $sessionId = bin2hex(random_bytes(16));
    //         setcookie('PHPSESSID', $sessionId);
    //     } else {
    //         $sessionId = $_COOKIE['PHPSESSID'];
    //     }

    //     $sessionData = $redis->get("session:$sessionId");
    //     if ($sessionData) {
    //         $_SESSION = unserialize($sessionData);
    //     } else {
    //         $_SESSION = [];
    //     }
    // }

    // function saveSession()
    // {
    //     global $redis;
    //     if (isset($_COOKIE['PHPSESSID'])) {
    //         $sessionId = $_COOKIE['PHPSESSID'];
    //         $redis->set("session:$sessionId", serialize($_SESSION));
    //     }
    // }
}

$server = new ServidorWeb('127.0.0.1', 8083);

$server->start();
