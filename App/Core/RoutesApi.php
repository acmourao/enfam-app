<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use Swoole\Http\Server;
use Swoole\Http\Request;
use Swoole\Http\Response;
use Phroute\Phroute\RouteParser;
use Phroute\Phroute\RouteCollector;
use Phroute\Phroute\Dispatcher;
use Phroute\Phroute\Exception\HttpRouteNotFoundException;
use EnfamApp\Core\Container;
use EnfamApp\Core\PhrouteHandlerResolver;
use EnfamApp\Controller\{
    UsuariosController,
    EstadosController
};

class RoutesApi
{
    private RouteCollector $router;
    private Dispatcher $dispatcher;
    private Container $container;
    private Server $http;

    public function __construct()
    {
        $this->container = Api::getInstance()->getContainer();
        $this->router = new RouteCollector(new RouteParser());
        $this->registerRoutes();
        $resolver = new PhrouteHandlerResolver($this->container);
        $this->dispatcher = new Dispatcher($this->router->getData(), $resolver);
        $this->container->logger->info("Routes initialized ...");
        $this->http = Api::getInstance()->getServer();
        $this->http->on('request', [$this, 'dispatch']);
    }

    private function registerRoutes(): void
    {
        $this->router->get('/usuarios', [UsuariosController::class, 'index']);
        $this->router->get('/ufs', [EstadosController::class, 'index']);
        $this->router->get('/usuario/{id:\d+}', [UsuariosController::class, 'find']);
        $this->router->get('/uf/{uf:}', [EstadosController::class, 'find']);
    }

    public function dispatch(Request $request, Response $response): void
    {
        $this->initializeGlobalsFromRequest($request);
        try {
            $uri_parse = parse_url($request->server['request_uri'], PHP_URL_PATH);
            if ($_SERVER["REQUEST_METHOD"] == 'GET') {
                $response->header('Content-Type', 'application/json');
            }
            // Allow from any origin
            $response->header('Access-Control-Allow-Origin', '*');
            $response->header('Access-Control-Allow-Credentials', 'true');
            $response->header('Access-Control-Allow-Headers', 'Content-Type, Authorization, X-Requested-With');
            $response->header('Access-Control-Expose-Headers', '*');
            $response->header('Access-Control-Max-Age', '86400');    // cache for 10 minutes
            $response->header('Access-Control-Allow-Methods', 'HEAD,GET,POST,OPTIONS,PUT,DELETE,PATCH');
            $response->header('Access-Control-Allow-Headers', 'Authorization,Accept,Origin,DNT,X-CustomHeader,Keep-Alive,User-Agent,X-Requested-With,If-Modified-Since,Cache-Control,Content-Type,Content-Ra$');
            if ($_SERVER["REQUEST_METHOD"] == "OPTIONS") {
                exit(0);
            }
            ob_start();
            $this->dispatcher->dispatch($_SERVER["REQUEST_METHOD"], $uri_parse);
            $content = ob_get_clean();
            $response->header('Content-Encoding', 'gzip');
            $response->header('Content-Length', strlen(gzencode($content)));
            $response->end(gzencode($content));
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
}
