<?php

declare(strict_types=1);

/**
 * Amorçage : autoload, configuration, services, routes.
 */

$ds = DIRECTORY_SEPARATOR;
$root = dirname(__DIR__, 2);

require $root . $ds . 'vendor' . $ds . 'autoload.php';

if (!is_file(__DIR__ . $ds . 'config.php')) {
    Flight::halt(500, 'Configuration absente : copiez app/config/config_sample.php vers app/config/config.php.');
}

$app = Flight::app();

/** @var array $config */
$config = require __DIR__ . $ds . 'config.php';

$app->set('app', $config['app'] ?? []);
$app->set('session_config', $config['session'] ?? []);
$app->set('flight.views.restrict_to_path', true);

$debug = !empty($config['app']['debug']);
ini_set('display_errors', $debug ? '1' : '0');

require __DIR__ . $ds . 'services.php';

$router = $app->router();
require __DIR__ . $ds . 'routes.php';

$app->start();
