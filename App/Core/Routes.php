<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use Swoole\Http\Server;
use Swoole\Http\Request;
use Swoole\Http\Response;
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
    private Server $http;
    private Request $request;
    private Response $response;

    public function __construct()
    {
        $this->container = Application::getInstance()->getContainer();
        $this->router = new RouteCollector();
        $this->registerRoutes();
        $resolver = new PhrouteHandlerResolver($this->container);
        $this->dispatcher = new Dispatcher($this->router->getData(), $resolver);
        $this->container->logger->info("Routes initialized ...");
        $this->http = Application::getInstance()->getServer();
        $this->http->on('request', [$this, 'dispatch']);
    }

    private function registerRoutes(): void
    {
        // Public routes
        $this->router->get('/auth', [LoginController::class, 'auth']);
        $this->router->post('/login', [LoginController::class, 'login']);
        // Auth routes
        $this->router->filter('auth', function () {
            // print_r($_SESSION);
            if (!isset($_SESSION["usuario"])) {
                Application::getInstance()->getRoutes()->getResponse()->redirect('/auth', 302);
                exit;
            }
        });
        // // Protected routes
        $this->router->group(['before' => 'auth'], function () {
            $this->router->get('/', [HomeController::class, 'index']);
            $this->router->get('/listar_usuarios', [HomeController::class, 'listar_usuarios']);
            $this->router->get('/logoff', [LoginController::class, 'logoff']);
            $this->router->get('/api/usuarios', [UsuariosController::class, 'index']);
            $this->router->get('/usuario/{id:\d+}', [UsuariosController::class, 'find']);
            $this->router->post('/usuario/save', [UsuariosController::class, 'save']);
            $this->router->get('/api/ufs', [EstadosController::class, 'index']);
            $this->router->get('/uf/{uf:\d+}', [EstadosController::class, 'find']);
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

    public function dispatch(Request $request, Response $response): void
    {
        $this->initializeGlobalsFromRequest($request);

        // $this->startSession();

        $this->request = $request;
        $this->response = $response;

        try {
            $uri_parse = parse_url($request->server['request_uri'], PHP_URL_PATH);
            if (str_starts_with($uri_parse, '/api')) {
                $this->dispatcher->dispatch($request->server['request_method'], $uri_parse);
            } else {
                ob_start();
                $this->dispatcher->dispatch($request->server['request_method'], $uri_parse);
                $content = ob_get_clean();
                $response->header('Content-Type', 'text/html');
                $response->header('Content-Encoding', 'gzip');
                $response->header('Content-Length', strlen(gzencode($content)));
                $response->end(gzencode($content));
            }
            $this->container->logger->info(session_id() . " " . $uri_parse);
            session_write_close(); // Ensure session data is saved
        } catch (HttpRouteNotFoundException $e) {
            $response->status(404);
            $response->end('404 Not Found');
        } catch (\Exception $e) {
            $response->status(500);
            $response->end('500 Internal Server Error');
            echo $e->getMessage();
        }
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

    public function getRequest(): Request
    {
        return $this->request;
    }

    public function getResponse(): Response
    {
        return $this->response;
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
