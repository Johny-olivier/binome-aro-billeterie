# Consignes pour les agents de développement

Le document de référence est `PLAN_PROJET.md`, à la racine du dépôt. Il décrit quoi faire, où, dans quel ordre, avec quels tests et quel commit.

## Règles à respecter à chaque étape

1. Lire les sections **A, B, E** une fois, puis **uniquement l'étape demandée** en section **G**.
2. Ne créer ou modifier que les **fichiers concernés** de l'étape. Si un fichier appartenant à l'autre membre du binôme doit changer : s'arrêter et expliquer le besoin à l'humain (issue `contrat`).
3. Ne prendre **aucune décision d'architecture** hors plan : pas de nouveau dossier, paquet Composer, table, colonne, route ni format JSON. Un manque se **signale**, ne se contourne pas.
4. Ne pas deviner l'API de FlightPHP : lire `vendor/flightphp/core` ou la documentation de la version installée.
5. Ne jamais inventer une source ni un chiffre : les sources de la note de recherche sont lues par un humain.
6. Avant de committer : exécuter les vérifications de l'étape, puis `find app bin -name '*.php' -exec php -l {} \;`, et utiliser le **message exact** de l'étape.
7. Jamais de secret, de base `.sqlite` ni de `config.php` dans Git.
8. En fin d'étape, répondre par : fichiers créés/modifiés, tests réalisés (résultat), points ouverts éventuels.

## Répartition

- **Binôme 1** (Johny-olivier, ETU004282) : accès, sécurité, clients, comptes, intégration.
- **Binôme 2** (hectorfresh, ETU4275) : données, design, billetterie.
- Un fichier a **un seul propriétaire** (sections D.2 et D.3 du plan).
