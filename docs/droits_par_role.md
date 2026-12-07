# Droits par rôle

> Source unique : `app/config/droits.php`. Ce document le reproduit pour les humains.
> Rôles en base : `utilisateur`, `gestionnaire`, `administrateur`. Le **visiteur** n'est pas un rôle en base : c'est une personne non connectée.
> Légende : ✓ autorisé · ✗ refusé · « siennes » = uniquement les données dont il est propriétaire.

| Action (clé de droit) | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter le catalogue public (`catalogue.voir`) | ✓ | ✓ | ✓ | ✓ |
| S'inscrire, se connecter, mot de passe oublié | ✓ | ✗ (redirigé) | ✗ (redirigé) | ✗ (redirigé) |
| Se déconnecter, modifier son profil (`profil.modifier`) | ✗ | ✓ | ✓ | ✓ |
| Clients : voir, créer, modifier (`clients.voir`, `clients.creer`, `clients.modifier`) | ✗ | ✓ | ✓ | ✓ |
| Clients : supprimer (`clients.supprimer`) | ✗ | ✗ | ✓ | ✓ |
| Catégories : voir (`categories.voir`) | ✗ | ✓ | ✓ | ✓ |
| Catégories : gérer (`categories.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Événements : voir (`evenements.voir`) | ✗ | ✓ | ✓ | ✓ |
| Événements : créer, modifier, publier, annuler, supprimer (`evenements.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Types de billet : voir (`types_billet.voir`) | ✗ | ✓ | ✓ | ✓ |
| Types de billet : gérer (`types_billet.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Commandes : créer (`commandes.creer`) | ✗ | ✓ | ✓ | ✓ |
| Commandes : voir, modifier, confirmer, annuler, imprimer les billets (`commandes.voir`, `commandes.modifier`, `commandes.confirmer`, `commandes.annuler`) | ✗ | siennes | toutes | toutes |
| Commandes : rembourser (`commandes.rembourser`) | ✗ | ✗ | ✓ | ✓ |
| Commandes : supprimer vers la corbeille (`commandes.supprimer`) | ✗ | ✗ | ✓ | ✓ |
| Billets : contrôle d'entrée (`billets.controler`) | ✗ | ✓ | ✓ | ✓ |
| Tableau de bord (`tableau_bord.voir`) | ✗ | ✗ | ✓ | ✓ |
| Journal des actions et historique (`journal.voir`) | ✗ | ✗ | ✓ | ✓ |
| Corbeille : voir, restaurer (`corbeille.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Corbeille : suppression définitive (`corbeille.purger`) | ✗ | ✗ | ✗ | ✓ |
| Comptes : lister, changer le rôle, activer/désactiver (`utilisateurs.gerer`) | ✗ | ✗ | ✗ | ✓ |

## Règles complémentaires

- **Propriété** : un `utilisateur` ne voit et n'agit que sur **ses** commandes ; toute commande d'autrui répond `404` (RG-14). Cette règle est vérifiée dans le contrôleur, pas dans `droits.php`.
- **Rôle jamais lu de la requête** : le rôle vient de la base, rechargé à chaque requête (RG-17).
- **Contrôle serveur** : chaque route de page et d'API porte sa garde. Masquer un bouton n'est qu'un confort d'interface.
- **Pages d'authentification** : un utilisateur déjà connecté est redirigé (garde « invité ») ; ce n'est pas une clé de droit.
