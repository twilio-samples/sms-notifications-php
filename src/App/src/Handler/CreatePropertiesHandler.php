<?php

declare(strict_types=1);

namespace App\Handler;

use Laminas\Diactoros\Response\JsonResponse;
use Mezzio\Router\RouterInterface;
use PhpDb\TableGateway\TableGateway;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

use function assert;
use function is_string;

final class CreatePropertiesHandler implements RequestHandlerInterface
{
    public function __construct(
        private readonly RouterInterface $router,
        private readonly TableGateway $tableGateway,
    ) {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $address = $request->getParsedBody()['address'] ?? '';
        $name    = $request->getParsedBody()['name'] ?? '';
        $phone   = $request->getParsedBody()['phone'] ?? '';

        assert(is_string($address));
        assert(is_string($name));
        assert(is_string($phone));

        if ($address === '' || $name === '' || $phone === '') {
            return new JsonResponse(
                ["error" => "name, address, and phone are required"],
                400,
            );
        }

        $this->tableGateway->insert(
            [
                'address' => $address,
                'name'    => $name,
                'phone'   => $phone,
            ]
        );

        return new JsonResponse(
            [
                "message"  => "Property created",
                "property" => $this->tableGateway->getLastInsertValue(),
            ],
            201
        );
    }
}
