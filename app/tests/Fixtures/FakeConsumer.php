<?php

declare(strict_types=1);

namespace Tests\Fixtures;

final class FakeConsumer
{
    public function __construct(
        public readonly FakeServiceInterface $service,
        public readonly string $label = 'default',
    ) {
    }
}
