<?php

declare(strict_types=1);

namespace Core;

use Core\Container;
use Core\Routes;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

class Application
{
    private static ?Application $instance = null;
    private Routes $routes;
    private Container $container;
    private Logger $logger;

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
        $this->logger = new Logger('enfam-app');
        $this->logger->pushHandler(new StreamHandler('/tmp/enfam-app.log', \Monolog\Level::Info));
        
        // Start session
        $this->startSession();

        // Initialize routes
        $this->logger->info("Inicializando rotas ... " . session_id());
        $this->routes = new Routes();
    }


    private function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
            $this->logger->info("Inicializando session ... " . session_id());
        }
    }

    public function getContainer(): Container
    {
        return $this->container;
    }

    public function getLogger(): Logger
    {
        return $this->logger;
    }

    public function run(): void
    {
        $this->routes->dispatch();
    }
}
