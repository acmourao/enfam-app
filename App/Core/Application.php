<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use EnfamApp\Core\Container;
use EnfamApp\Core\Routes;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

class Application
{
    private static ?Application $instance = null;
    private Routes $routes;
    private Container $container;
    public Logger $logger;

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
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
            $this->logger = new Logger('enfam-app');
            $this->logger->pushHandler(new StreamHandler('/tmp/enfam-app.log', \Monolog\Level::Info));
            //$this->logger->info("Inicializando application ... " . session_id());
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
