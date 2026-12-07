<?php

declare(strict_types=1);

/**
 * Configuration d'exemple, versionnée.
 * Copier ce fichier vers config.php (local, jamais commité) et l'adapter.
 */

return [
    'nom_application' => 'BilleterieApp',
    'devise' => 'MGA',
    'fuseau_horaire' => 'Indian/Antananarivo',
    'mode_debug' => false,
    'base_de_donnees' => dirname(__DIR__, 2) . '/storage/base/billetterie.sqlite',
    'session' => [
        'duree_inactivite' => 1800,
        'duree_maximale' => 28800,
    ],
];
