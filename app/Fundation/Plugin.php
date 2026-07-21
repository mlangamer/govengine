<?php

declare(strict_types=1);

namespace GovEngine\Foundation;

final class Plugin
{
    private Application $app;

    private Kernel $kernel;

    public function __construct()
    {
        $this->app = new Application();

        $this->kernel = new Kernel($this->app);
    }

    public function boot(): void
    {
        $this->kernel->boot();
    }
}