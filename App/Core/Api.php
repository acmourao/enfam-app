<?php

namespace EnfamApp\Core;

use Swoole\Http\Server;
use EnfamApp\Core\Container;
use EnfamApp\Core\RoutesApi;

class Api
{
    private static ?Api $instance = null;
    private RoutesApi $routes;
    private Container $container;
    private Server $http;

    private function __construct()
    {
        self::$instance = $this;

        $this->container = Container::getInstance();
        $this->http = new Server('127.0.0.1', 8084);
        $this->routes = new RoutesApi();

        echo "\n\nServidor web iniciado em http://{$this->http->host}:{$this->http->port}\n";
        $this->container->logger->info("Application initialized ...");

        $this->http->start();

        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

    }

    public static function getInstance(): Api
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getContainer(): Container
    {
        return $this->container;
    }

    public function getRoutes(): RoutesApi
    {
        return $this->routes;
    }

    public function getServer(): Server
    {
        return $this->http;
    }

    function startSession(): void
    {
        // if (!isset($_COOKIE['PHPSESSID'])) {
        //     $sessionId = bin2hex(random_bytes(16));
        //     setcookie('PHPSESSID', $sessionId);
        // } else {
        //     $sessionId = $_COOKIE['PHPSESSID'];
        // }
    }
}