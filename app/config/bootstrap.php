<?php

declare(strict_types=1);

/**
 * Démarrage de l'application : fuseau, configuration, vues, routes.
 * Appelé une seule fois par public/index.php.
 */

$racine = dirname(__DIR__, 2);

$config = require __DIR__ . '/config.php';

Flight::set('config', $config);
Flight::set('flight.views.path', $racine . '/app/views');

date_default_timezone_set($config['fuseau_horaire']);

require __DIR__ . '/routes.php';
