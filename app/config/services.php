<?php

declare(strict_types=1);

use flight\Engine;
use flight\database\PdoWrapper;
use flight\debug\database\PdoQueryCapture;
use flight\debug\tracy\TracyExtensionLoader;
use Tracy\Debugger;

/** @var array $config */
/** @var Engine $app */

$debug = !empty($config['app']['debug']);
$root = dirname(__DIR__, 2);

$logDirectory = $root . '/storage/logs';
if (!is_dir($logDirectory)) {
    mkdir($logDirectory, 0775, true);
}

Debugger::enable($debug ? Debugger::Development : Debugger::Production);
Debugger::$logDirectory = $logDirectory;
Debugger::$strictMode = $debug;
Debugger::$maxLen = 1000;

if ($debug && Debugger::$showBar === true && PHP_SAPI !== 'cli') {
    new TracyExtensionLoader($app);
}

$dbPath = $config['database']['file_path'] ?? null;
if (empty($dbPath) || !is_file($dbPath)) {
    Flight::halt(500, 'Base de données absente. Exécutez : php bin/install.php');
}

$dsn = 'sqlite:' . $dbPath;
$pdoClass = $debug && class_exists(PdoQueryCapture::class) ? PdoQueryCapture::class : PdoWrapper::class;

$app->register('db', $pdoClass, [
    $dsn,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
]);

$app->db()->exec('PRAGMA foreign_keys = ON');
$app->db()->exec('PRAGMA busy_timeout = 5000');
