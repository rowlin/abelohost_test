<?php

declare(strict_types=1);

namespace Tests\Unit;

use Interfaces\PostRepositoryInterface;
use PHPUnit\Framework\TestCase;
use Services\PostViewService;

final class PostViewServiceTest extends TestCase
{
    public function testRegistersValidIp(): void
    {
        $repository = $this->createMock(PostRepositoryInterface::class);
        $repository->expects($this->once())
            ->method('tryRegisterView')
            ->with(5, '203.0.113.7')
            ->willReturn(true);

        $this->assertTrue((new PostViewService($repository))->register(5, '203.0.113.7'));
    }

    public function testIgnoresMissingOrInvalidIp(): void
    {
        $repository = $this->createMock(PostRepositoryInterface::class);
        $repository->expects($this->never())->method('tryRegisterView');

        $service = new PostViewService($repository);

        $this->assertFalse($service->register(5, ''));
        $this->assertFalse($service->register(5, 'not-an-ip'));
    }
}
