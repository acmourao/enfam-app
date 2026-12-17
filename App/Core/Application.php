<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use EnfamApp\Core\Container;
use EnfamApp\Core\Routes;

class Application
{
    private static ?Application $instance = null;
    private Routes $routes;
    private Container $container;

    private function __construct()
    {
        self::$instance = $this;

        $this->container = Container::getInstance();
        $this->routes = new Routes();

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

    public function run(): void
    {
        $this->routes->dispatch();
    }
}
