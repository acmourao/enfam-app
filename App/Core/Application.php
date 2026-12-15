<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use Swoole\Http\Server;
use EnfamApp\Core\Container;
use EnfamApp\Core\Routes;

class Application
{
    private static ?Application $instance = null;
    private Routes $routes;
    private Container $container;
    private Server $http;

    private function __construct()
    {
        self::$instance = $this;

        $this->container = Container::getInstance();
        $this->http = new Server('127.0.0.1', 8083);
        $this->routes = new Routes();
        $_SESSION["PHPSESSID"] = bin2hex(random_bytes(16));
        // if (!isset($_COOKIE['PHPSESSID'])) {
        //     $sessionId = bin2hex(random_bytes(16));
        //     setcookie('PHPSESSID', $sessionId);
        // } else {
        //     $sessionId = $_COOKIE['PHPSESSID'];
        // }

        echo "\n\nServidor web iniciado em http://{$this->http->host}:{$this->http->port}\n";
        $this->container->logger->info("Application initialized ...");

        $this->http->start();

        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

    }

    public static function getInstance(): Application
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

    public function getRoutes(): Routes
    {
        return $this->routes;
    }

    public function getServer(): Server
    {
        return $this->http;
    }

    public function run(): void
    {
        $this->routes->dispatch();
    }
}
