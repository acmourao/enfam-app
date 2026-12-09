<?php

declare(strict_types=1);

namespace Core;

use Core\Container;
use Core\Routes;

class Application
{
    private static ?Application $instance = null;
    private Routes $routes;
    private Container $container;

    private function __construct()
    {
        self::$instance = $this;
        $this->container = Container::getInstance();
        $this->initialize();
    }

    public static function getInstance(): Application
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function initialize(): void
    {
        // Start session
        $this->startSession();

        // Initialize routes
        $this->routes = new Routes();
    }


    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function getContainer(): Container
    {
        return $this->container;
    }

    public function run(): void
    {
        $this->routes->dispatch();
    }
}
