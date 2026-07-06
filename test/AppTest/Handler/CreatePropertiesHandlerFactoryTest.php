<?php

declare(strict_types=1);

namespace AppTest\Handler;

use App\Handler\CreatePropertiesHandler;
use App\Handler\CreatePropertiesHandlerFactory;
use AppTest\InMemoryContainer;
use Mezzio\Router\RouterInterface;
use Mezzio\Template\TemplateRendererInterface;
use PHPUnit\Framework\TestCase;

final class CreatePropertiesHandlerFactoryTest extends TestCase
{
    public function testFactoryWithoutTemplate(): void
    {
        $container = new InMemoryContainer();
        $container->setService(RouterInterface::class, $this->createMock(RouterInterface::class));

        $factory  = new CreatePropertiesHandlerFactory();
        $homePage = $factory($container);

        self::assertInstanceOf(CreatePropertiesHandler::class, $homePage);
    }

    public function testFactoryWithTemplate(): void
    {
        $container = new InMemoryContainer();
        $container->setService(RouterInterface::class, $this->createMock(RouterInterface::class));
        $container->setService(TemplateRendererInterface::class, $this->createMock(TemplateRendererInterface::class));

        $factory  = new CreatePropertiesHandlerFactory();
        $homePage = $factory($container);

        self::assertInstanceOf(CreatePropertiesHandler::class, $homePage);
    }
}
