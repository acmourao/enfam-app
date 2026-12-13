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
        $this->container->logger->info(session_id() . " Routes initialized");
    }

    private function registerRoutes(): void
    {
        // Public routes
        $this->router->post('/login', [LoginController::class, 'login']);

        // Auth routes
        $this->router->filter('auth', function () {
            if ($_SESSION["usuario"] == null) {
                header('Location: /login.php');
            }
        });
        // // Protected routes
        $this->router->group(['before' => 'auth'], function($router) {
            $router->get('/', [HomeController::class, 'index']);
            $router->get('/logoff', [LoginController::class, 'logoff']);
            $router->get('/usuarios', [UsuariosController::class, 'index']);
            $router->get('/usuario/{id:\d+}', [UsuariosController::class, 'find']);
            $router->post('/usuario/save', [UsuariosController::class, 'save']);
            $router->get('/ufs', [EstadosController::class, 'index']);
            $router->get('/uf/{uf:\d+}', [EstadosController::class, 'find']);
        });
        // $this->router->group(['prefix' => 'admin'], function ($router) {
        //     $router->get('pages', function () {
        //         return 'page management';
        //     });
        // });
        // $this->router->filter('statsStart', function () {
        //     setPageStartTime(microtime(true));
        // });
        // $this->router->filter('statsComplete', function () {
        //     var_dump('Page load time: ' . (microtime(true) - getPageStartTime()));
        // });
    }

    public function dispatch(): void
    {
        try {
            $uri_parse = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            $this->dispatcher->dispatch($_SERVER['REQUEST_METHOD'],$uri_parse);
            $this->container->logger->info(session_id() . " " . $uri_parse);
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
