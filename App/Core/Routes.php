<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\Exception\HttpRouteNotFoundException;
use EnfamApp\Core\Container;
use EnfamApp\Core\PhrouteHandlerResolver;
use EnfamApp\Controller\{
    HomeController,
    LoginController,
    UsuariosController,
    EstadosController
};

class Routes
{
    private RouteCollector $router;
    private Dispatcher $dispatcher;
    private Container $container;

    public function __construct()
    {
        $this->container = Application::getInstance()->getContainer();
        $this->router = new RouteCollector();
        $this->registerRoutes();
        $resolver = new PhrouteHandlerResolver($this->container);
        $this->dispatcher = new Dispatcher($this->router->getData(), $resolver);
    }

    private function registerRoutes(): void
    {
        // Public routes
        $this->router->get('/', [HomeController::class, 'index']);
        // Auth routes
        $this->router->get('/login', [LoginController::class, 'login']);
        $this->router->get('/logoff', [LoginController::class, 'logoff']);
        $this->router->get('/usuarios', [UsuariosController::class, 'index']);
        $this->router->get('/usuario/{id:\d+}', [UsuariosController::class, 'find']);
        $this->router->post('/usuario/save', [UsuariosController::class, 'save']);
        $this->router->get('/ufs', [EstadosController::class, 'index']);
        $this->router->get('/uf/{uf:\d+}', [EstadosController::class, 'find']);

        // // Protected routes
        // $this->router->group(['before' => 'auth'], function($router) {
        //     $router->get('/blog/create', [BlogController::class, 'index']);
        //     $router->post('/blog/create', [BlogController::class, 'create']);
        //     $router->get('/blog/edit/{id:\d+}', [BlogController::class, 'edit']);
        //     $router->post('/blog/edit/{id:\d+}', [BlogController::class, 'update']);
        //     $router->get('/blog/delete/{id:\d+}', [BlogController::class, 'delete']);
        // });
    }

    public function dispatch(): void
    {
        try {
            $uri_parse = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $this->dispatcher->dispatch($_SERVER['REQUEST_METHOD'],$uri_parse);
            Application::getInstance()->logger->info(session_id() . " " . $uri_parse);
        } catch (HttpRouteNotFoundException $e) {
            $this->handleNotFound();
        } catch (\Exception $e) {
            $this->handleError($e);
        }
    }

    private function handleNotFound(): void
    {
        http_response_code(404);
    }

    private function handleError(\Exception $e): void
    {
        echo $e->getMessage();
        http_response_code(500);
    }
}
