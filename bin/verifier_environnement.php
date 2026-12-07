<?php

declare(strict_types=1);

/**
 * Vérifie que l'environnement local peut faire tourner BilleterieApp.
 * Affiche un rapport lisible et retourne un code de sortie non nul si un
 * prérequis manque. Utilisable sur les deux machines du binôme.
 */

const VERSION_MINIMUM_PHP = '8.2.0';
const EXTENSIONS_REQUISES = ['pdo_sqlite', 'sqlite3', 'mbstring', 'json'];
const DOSSIERS_ECRITURE = ['storage/base', 'storage/logs', 'storage/courriels'];

$manques = [];
$racine = dirname(__DIR__);

echo "Vérification de l'environnement BilleterieApp\n";
echo str_repeat('-', 48), "\n";

$versionOk = version_compare(PHP_VERSION, VERSION_MINIMUM_PHP, '>=');
afficherResultat('PHP', PHP_VERSION . ' (minimum ' . VERSION_MINIMUM_PHP . ')', $versionOk);

if (!$versionOk) {
    $manques[] = 'PHP ' . VERSION_MINIMUM_PHP . ' ou supérieur';
}

foreach (EXTENSIONS_REQUISES as $extension) {
    $presente = extension_loaded($extension);
    afficherResultat('Extension ' . $extension, $presente ? 'présente' : 'absente', $presente);

    if (!$presente) {
        $manques[] = 'extension PHP ' . $extension;
    }
}

foreach (DOSSIERS_ECRITURE as $dossier) {
    [$ok, $detail] = verifierEcriture($racine . '/' . $dossier);
    afficherResultat('Écriture ' . $dossier, $detail, $ok);

    if (!$ok) {
        $manques[] = 'écriture dans ' . $dossier;
    }
}

echo str_repeat('-', 48), "\n";

if ($manques === []) {
    echo "OK : l'environnement est prêt.\n";

    exit(0);
}

echo "Manques à corriger :\n";

foreach ($manques as $manque) {
    echo ' - ' . $manque . "\n";
}

exit(1);

function afficherResultat(string $libelle, string $detail, bool $ok): void
{
    printf("[%s] %-28s %s\n", $ok ? 'OK' : 'MANQUE', $libelle, $detail);
}

/**
 * Vérifie qu'un dossier existe et qu'on peut réellement y écrire un fichier.
 *
 * @return array{0: bool, 1: string}
 */
function verifierEcriture(string $chemin): array
{
    if (!is_dir($chemin)) {
        return [false, 'dossier absent : ' . $chemin];
    }

    if (!is_writable($chemin)) {
        return [false, 'dossier non inscriptible : ' . $chemin];
    }

    $fichier = $chemin . '/.verification-' . bin2hex(random_bytes(4));

    if (@file_put_contents($fichier, 'ok') === false) {
        return [false, 'écriture impossible : ' . $chemin];
    }

    @unlink($fichier);

    return [true, 'dossier inscriptible'];
}
