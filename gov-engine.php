<?php
/**
 * Plugin Name: GovEngine
 * Plugin URI: https://github.com/mlangamer/govengine
 * Description: Framework para desenvolvimento de plugins WordPress.
 * Version: 0.1.0
 * Requires PHP: 8.3
 * Requires at least: 6.8
 * Author: Marcos Langamer
 * License: GPL-2.0-or-later
 * Text Domain: govengine
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Constantes
|--------------------------------------------------------------------------
*/

define('GOVENGINE_VERSION', '0.1.0');
define('GOVENGINE_FILE', __FILE__);
define('GOVENGINE_PATH', plugin_dir_path(__FILE__));
define('GOVENGINE_URL', plugin_dir_url(__FILE__));

/*
|--------------------------------------------------------------------------
| Composer
|--------------------------------------------------------------------------
*/

$autoload = GOVENGINE_PATH . 'vendor/autoload.php';

if (file_exists($autoload)) {
    require_once $autoload;
}

/*
|--------------------------------------------------------------------------
| Bootstrap
|--------------------------------------------------------------------------
*/

$bootstrap = GOVENGINE_PATH . 'bootstrap/app.php';

if (file_exists($bootstrap)) {
    require_once $bootstrap;
}