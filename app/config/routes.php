<?php

declare(strict_types=1);

/**
 * Inclusion de tous les fichiers de routes, un par domaine.
 */

$dossierRoutes = dirname(__DIR__) . '/routes';

foreach (glob($dossierRoutes . '/*.php') as $fichierRoute) {
    require $fichierRoute;
}
