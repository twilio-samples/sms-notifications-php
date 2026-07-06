<?php

declare(strict_types=1);

namespace App\Handler;

use Mezzio\Router\RouterInterface;
use PhpDb\Adapter\AdapterInterface;
use PhpDb\TableGateway\TableGateway;
use Psr\Container\ContainerInterface;
use Psr\Http\Server\RequestHandlerInterface;

use function assert;

final class CreatePropertiesHandlerFactory
{
    public function __invoke(ContainerInterface $container): RequestHandlerInterface
    {
        $router = $container->get(RouterInterface::class);
        assert($router instanceof RouterInterface);

        $dbAdapter = match ($_ENV['APP_ENV'] ?? 'prodution') {
            'testing' => 'Db\TestingAdapter',
            default   =>  AdapterInterface::class,
        };

        $adapter = $container->get($dbAdapter);
        assert($adapter instanceof AdapterInterface);

        $tableGateway = new TableGateway("properties", $adapter);

        return new CreatePropertiesHandler($router, $tableGateway);
    }
}
