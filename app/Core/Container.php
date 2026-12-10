<?php

declare(strict_types=1);

namespace Core;

/**
 * Minimal autowiring container. Interface implementations are bound in index.php.
 */
final class Container
{
    /** @var array<string, callable(self): object|string> */
    private array $bindings = [];

    /** @var array<string, object> */
    private array $instances = [];

    public function set(string $id, callable|string $binding): void
    {
        $this->bindings[$id] = $binding;
    }

    /**
     * @param array<string, callable|string> $bindings
     */
    public function bind(array $bindings): void
    {
        foreach ($bindings as $id => $binding) {
            $this->set($id, $binding);
        }
    }

    public function get(string $id): object
    {
        return $this->instances[$id] ??= $this->resolve($id);
    }

    private function resolve(string $id): object
    {
        $binding = $this->bindings[$id] ?? null;

        if (is_string($binding)) {
            if ($binding === $id) {
                throw new \RuntimeException("Service cannot be bound to itself: {$id}");
            }

            return $this->get($binding);
        }

        if ($binding !== null) {
            return $binding($this);
        }

        if (!class_exists($id)) {
            throw new \RuntimeException("Service not found: {$id}");
        }

        $constructor = (new \ReflectionClass($id))->getConstructor();
        if ($constructor === null) {
            return new $id();
        }

        $arguments = [];
        foreach ($constructor->getParameters() as $parameter) {
            $type = $parameter->getType();
            if ($type instanceof \ReflectionNamedType && !$type->isBuiltin()) {
                $arguments[] = $this->get($type->getName());
            } elseif ($parameter->isDefaultValueAvailable()) {
                $arguments[] = $parameter->getDefaultValue();
            } else {
                throw new \RuntimeException("Cannot resolve \${$parameter->getName()} for {$id}");
            }
        }

        return new $id(...$arguments);
    }
}
