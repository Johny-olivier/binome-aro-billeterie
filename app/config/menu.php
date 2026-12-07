<?php

declare(strict_types=1);

/**
 * Menu de l'application, filtré par les droits à l'affichage.
 *
 * Chaque entrée porte le droit qui la rend visible (clé de app/config/droits.php).
 * Une section sans droit (url et droit à null) n'est affichée que si au moins
 * un de ses enfants est autorisé. Deux niveaux au maximum.
 */

return [
    [
        'libelle' => 'Ventes',
        'url' => null,
        'droit' => null,
        'icone' => 'ventes',
        'enfants' => [
            ['libelle' => 'Nouvelle commande', 'url' => '/commandes/nouvelle', 'droit' => 'commandes.creer', 'icone' => 'ajouter'],
            ['libelle' => 'Commandes', 'url' => '/commandes', 'droit' => 'commandes.voir', 'icone' => 'liste'],
            ['libelle' => "Contrôle d'entrée", 'url' => '/billets/controle', 'droit' => 'billets.controler', 'icone' => 'controle'],
        ],
    ],
    [
        'libelle' => 'Clients',
        'url' => '/clients',
        'droit' => 'clients.voir',
        'icone' => 'clients',
        'enfants' => [],
    ],
    [
        'libelle' => 'Référentiels',
        'url' => null,
        'droit' => null,
        'icone' => 'referentiels',
        'enfants' => [
            ['libelle' => 'Catégories', 'url' => '/categories', 'droit' => 'categories.voir', 'icone' => 'categories'],
            ['libelle' => 'Événements', 'url' => '/evenements', 'droit' => 'evenements.voir', 'icone' => 'evenements'],
            ['libelle' => 'Types de billet', 'url' => '/types-billet', 'droit' => 'types_billet.voir', 'icone' => 'billets'],
        ],
    ],
    [
        'libelle' => 'Pilotage',
        'url' => null,
        'droit' => null,
        'icone' => 'pilotage',
        'enfants' => [
            ['libelle' => 'Tableau de bord', 'url' => '/tableau-de-bord', 'droit' => 'tableau_bord.voir', 'icone' => 'tableau'],
            ['libelle' => 'Journal', 'url' => '/journal', 'droit' => 'journal.voir', 'icone' => 'journal'],
            ['libelle' => 'Corbeille', 'url' => '/corbeille', 'droit' => 'corbeille.gerer', 'icone' => 'corbeille'],
        ],
    ],
    [
        'libelle' => 'Administration',
        'url' => null,
        'droit' => null,
        'icone' => 'administration',
        'enfants' => [
            ['libelle' => 'Comptes', 'url' => '/utilisateurs', 'droit' => 'utilisateurs.gerer', 'icone' => 'comptes'],
        ],
    ],
    [
        'libelle' => 'Catalogue public',
        'url' => '/',
        'droit' => 'catalogue.voir',
        'icone' => 'catalogue',
        'enfants' => [],
    ],
    [
        'libelle' => 'Mon compte',
        'url' => '/profil',
        'droit' => 'profil.modifier',
        'icone' => 'profil',
        'enfants' => [],
    ],
];
