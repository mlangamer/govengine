<?php

declare(strict_types=1);

namespace GovEngine\Container;

final class Container
{
    /**
     * @var array<string, mixed>
     */
    private array $instances = [];

    public function singleton(string $id, mixed $instance): void
    {
        $this->instances[$id] = $instance;
    }

    public function has(string $id): bool
    {
        return isset($this->instances[$id]);
    }

    public function get(string $id): mixed
    {
        return $this->instances[$id] ?? null;
    }
}