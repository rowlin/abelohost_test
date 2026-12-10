<?php

declare(strict_types=1);

namespace Tests\Fixtures;

final class FakeService implements FakeServiceInterface
{
    public function __construct(private readonly string $name = 'default')
    {
    }

    public function name(): string
    {
        return $this->name;
    }
}
