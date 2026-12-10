<?php

declare(strict_types=1);

namespace Core;

/**
 * Minimal autowiring container. Interfaces are bound via factories in index.php.
 */
final class Container
{
    /** @var array<string, callable(self): object> */
    private array $factories = [];

    /** @var array<string, object> */
    private array $instances = [];

    public function set(string $id, callable $factory): void
    {
        $this->factories[$id] = $factory;
    }

    public function get(string $id): object
    {
        return $this->instances[$id] ??= $this->resolve($id);
    }

    private function resolve(string $id): object
    {
        if (isset($this->factories[$id])) {
            return ($this->factories[$id])($this);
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
