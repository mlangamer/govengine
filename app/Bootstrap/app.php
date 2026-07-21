<?php

declare(strict_types=1);

use GovEngine\Foundation\Plugin;

if (! class_exists(Plugin::class)) {
    return;
}

$plugin = new Plugin();

$plugin->boot();