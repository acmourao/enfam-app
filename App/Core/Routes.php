<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use Phroute\Phroute\RouteParser;
use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\Exception\HttpRouteNotFoundException;
use EnfamApp\Core\Container;
use EnfamApp\Core\PhrouteHandlerResolver;
use EnfamApp\Controller\{
    ViewController,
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
        $this->router = new RouteCollector(new RouteParser());
        $this->registerRoutes();
        $resolver = new PhrouteHandlerResolver($this->container);
        $this->dispatcher = new Dispatcher($this->router->getData(), $resolver);
        $this->container->logger->info("Routes initialized ...");
    }

    private function registerRoutes(): void
    {
        // Public routes
        $this->router->get('/auth', [LoginController::class, 'auth']);
        $this->router->post('/login', [LoginController::class, 'login']);
        // Auth routes
        $this->router->filter('validar', function () {
            // print_r($_SESSION);
            if (!isset($_SESSION["usuario"])) {
                LoginController::auth();
                exit;
            }
        });
        // // Protected routes
        $this->router->group(['before' => 'validar'], function () {
            $this->router->get('/', [ViewController::class, 'index']);
            $this->router->get('/usuarios', [UsuariosController::class, 'index']);
            $this->router->get('/ufs', [EstadosController::class, 'index']);
            $this->router->get('/usuario/{id:\d+}', [UsuariosController::class, 'find']);
            $this->router->get('/uf/{uf:}', [EstadosController::class, 'find']);
            $this->router->get('/listar_usuarios', [ViewController::class, 'listar_usuarios']);
            $this->router->get('/editar_usuario/{id:\d+}', [ViewController::class, 'editar_usuario']);
            $this->router->get('/logoff', [LoginController::class, 'logoff']);
            $this->router->post('/usuario/save', [UsuariosController::class, 'save']);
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

            // Allow from any origin
            if (isset($_SERVER["HTTP_ORIGIN"])) {
                // You can decide if the origin in $_SERVER['HTTP_ORIGIN'] is something you want to allow, or as we do here, just allow all
                header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
            } else {
                //No HTTP_ORIGIN set, so we allow any. You can disallow if needed here
                header("Access-Control-Allow-Origin: *");
            }

            header("Access-Control-Allow-Credentials: true");
            header("Access-Control-Max-Age: 600");    // cache for 10 minutes

            if ($_SERVER["REQUEST_METHOD"] == "OPTIONS") {
                if (isset($_SERVER["HTTP_ACCESS_CONTROL_REQUEST_METHOD"]))
                    header("Access-Control-Allow-Methods: POST, GET, OPTIONS, DELETE, PUT"); //Make sure you remove those you do not want to support

                if (isset($_SERVER["HTTP_ACCESS_CONTROL_REQUEST_HEADERS"]))
                    header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");
            }
            $this->dispatcher->dispatch($_SERVER['REQUEST_METHOD'], $uri_parse);

            $this->container->logger->info(session_id() . " " . $uri_parse);

            session_write_close(); // Ensure session data is saved
        } catch (HttpRouteNotFoundException $e) {
            header('HTTP/1.1 404 Página não encontrada!');
            http_response_code(404);
        } catch (\Exception $e) {
            header('HTTP/1.1 500 Internal Server Error');
            echo $e->getMessage();
        }
    }

}
