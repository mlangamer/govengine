<?php

declare(strict_types=1);

namespace GovEngine\Foundation;

use GovEngine\Container\Container;

final class Application
{
    private Container $container;

    public function __construct()
    {
        $this->container = new Container();
    }

    public function container(): Container
    {
        return $this->container;
    }

    public function boot(): void
    {
        // Providers serão carregados futuramente.
    }
}