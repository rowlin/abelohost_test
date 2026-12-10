<?php

declare(strict_types=1);

namespace Tests\Unit;

use Core\Container;
use PHPUnit\Framework\TestCase;
use RuntimeException;
use Tests\Fixtures\FakeConsumer;
use Tests\Fixtures\FakeService;
use Tests\Fixtures\FakeServiceInterface;

final class ContainerTest extends TestCase
{
    public function testAutowiresConstructorDependenciesThroughInterfaceBinding(): void
    {
        $container = new Container();
        $container->bind([FakeServiceInterface::class => FakeService::class]);

        $consumer = $container->get(FakeConsumer::class);

        $this->assertInstanceOf(FakeConsumer::class, $consumer);
        $this->assertInstanceOf(FakeService::class, $consumer->service);
        $this->assertSame('default', $consumer->label);
        $this->assertSame('default', $consumer->service->name());
    }

    public function testServicesAreSharedWithinContainer(): void
    {
        $container = new Container();
        $container->bind([FakeServiceInterface::class => FakeService::class]);

        $this->assertSame(
            $container->get(FakeConsumer::class),
            $container->get(FakeConsumer::class)
        );
    }

    public function testFactoryBindingReceivesContainer(): void
    {
        $container = new Container();
        $container->set(
            FakeServiceInterface::class,
            static fn (Container $c): FakeServiceInterface => new FakeService('factory')
        );

        $this->assertSame('factory', $container->get(FakeConsumer::class)->service->name());
    }

    public function testServiceCannotBeBoundToItself(): void
    {
        $container = new Container();
        $container->set(FakeServiceInterface::class, FakeServiceInterface::class);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('bound to itself');

        $container->get(FakeServiceInterface::class);
    }
}
