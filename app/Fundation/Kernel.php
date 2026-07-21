<?php

declare(strict_types=1);

namespace GovEngine\Foundation;

final class Kernel
{
    public function __construct(
        private readonly Application $app
    ) {
    }

    public function boot(): void
    {
        $this->app->boot();
    }
}