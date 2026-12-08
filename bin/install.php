#!/usr/bin/env php
<?php

declare(strict_types=1);

/**
 * Installateur de la base Gargotte.
 * Usage : php bin/install.php [--force]
 */

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "Ce script s'exécute en ligne de commande.\n");
    exit(1);
}

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$configFile = $root . '/app/config/config.php';
$sampleFile = $root . '/app/config/config_sample.php';

if (!is_file($configFile)) {
    if (!copy($sampleFile, $configFile)) {
        fwrite(STDERR, "Impossible de créer app/config/config.php.\n");
        exit(1);
    }
    echo "app/config/config.php créé depuis le modèle.\n";
}

/** @var array $config */
$config = require $configFile;
$dbPath = $config['database']['file_path'] ?? $root . '/database/gargotte.sqlite';
$force = in_array('--force', $argv, true);

if (is_file($dbPath) && filesize($dbPath) > 0 && !$force) {
    fwrite(STDERR, "La base existe déjà : {$dbPath}\n");
    fwrite(STDERR, "Utilisez php bin/install.php --force pour la recréer.\n");
    exit(2);
}

if (!is_dir(dirname($dbPath)) && !mkdir(dirname($dbPath), 0775, true)) {
    fwrite(STDERR, "Impossible de créer le dossier de la base.\n");
    exit(1);
}

if (is_file($dbPath)) {
    unlink($dbPath);
}

try {
    $pdo = new PDO('sqlite:' . $dbPath, null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA foreign_keys = ON');

    foreach (['schema.sql', 'seed.sql'] as $file) {
        $path = $root . '/base/' . $file;
        if (!is_file($path)) {
            throw new RuntimeException("Fichier absent : {$path}");
        }
        $pdo->exec((string) file_get_contents($path));
        echo "Exécuté : base/{$file}\n";
    }

    $tables = ['users', 'customers', 'categories', 'products', 'orders', 'order_lines'];
    foreach ($tables as $table) {
        $count = (int) $pdo->query('SELECT COUNT(*) FROM ' . $table)->fetchColumn();
        echo str_pad($table, 14) . $count . " ligne(s)\n";
    }

    $integrity = $pdo->query('PRAGMA integrity_check')->fetchColumn();
    echo "Intégrité SQLite : {$integrity}\n";
    echo "Base prête : {$dbPath}\n";
    echo "Comptes de démonstration : admin@gargotte.fr / gerant@gargotte.fr / serveur@gargotte.fr (mot de passe : password)\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'Échec : ' . $exception->getMessage() . "\n");
    exit(1);
}
