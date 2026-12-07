<?php

declare(strict_types=1);

/**
 * Source unique des droits de l'application.
 *
 * Clé de droit => rôles autorisés.
 * « visiteur » n'est jamais stocké en base : il désigne une personne non
 * connectée. Les rôles en base sont « utilisateur », « gestionnaire » et
 * « administrateur ».
 *
 * La propriété des données (par exemple : un utilisateur ne voit que ses
 * commandes) ne s'exprime pas ici : elle est vérifiée dans le contrôleur.
 */

$tous = ['visiteur', 'utilisateur', 'gestionnaire', 'administrateur'];
$connectes = ['utilisateur', 'gestionnaire', 'administrateur'];
$gestionnaires = ['gestionnaire', 'administrateur'];
$administrateurs = ['administrateur'];

return [
    // Catalogue public
    'catalogue.voir' => $tous,

    // Compte
    'profil.modifier' => $connectes,

    // Clients
    'clients.voir' => $connectes,
    'clients.creer' => $connectes,
    'clients.modifier' => $connectes,
    'clients.supprimer' => $gestionnaires,

    // Catégories
    'categories.voir' => $connectes,
    'categories.gerer' => $gestionnaires,

    // Événements
    'evenements.voir' => $connectes,
    'evenements.gerer' => $gestionnaires,

    // Types de billet
    'types_billet.voir' => $connectes,
    'types_billet.gerer' => $gestionnaires,

    // Commandes (propriété vérifiée en plus dans le contrôleur)
    'commandes.creer' => $connectes,
    'commandes.voir' => $connectes,
    'commandes.modifier' => $connectes,
    'commandes.confirmer' => $connectes,
    'commandes.annuler' => $connectes,
    'commandes.rembourser' => $gestionnaires,
    'commandes.supprimer' => $gestionnaires,

    // Billetterie
    'billets.controler' => $connectes,

    // Pilotage
    'tableau_bord.voir' => $gestionnaires,
    'journal.voir' => $gestionnaires,
    'corbeille.gerer' => $gestionnaires,
    'corbeille.purger' => $administrateurs,

    // Administration des comptes
    'utilisateurs.gerer' => $administrateurs,
];
