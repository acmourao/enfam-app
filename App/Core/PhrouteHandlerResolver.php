<?php

declare(strict_types=1);

namespace EnfamApp\Core;

use Phroute\Phroute\HandlerResolverInterface;
use EnfamApp\Core\Container;

class PhrouteHandlerResolver implements HandlerResolverInterface
{
    private Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function resolve(mixed $handler)
    {
        // Se o handler for ['NomeDaClasse', 'metodo'], instancia via container
        if (is_array($handler) && is_string($handler[0])) {
            $handler[0] = $this->container->get($handler[0]);
        }

        return $handler;
    }
}