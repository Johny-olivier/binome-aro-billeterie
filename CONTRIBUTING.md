# Règles de travail

Résumé des sections E et F de `PLAN_PROJET.md`.

## Code

- Tout ce qui est métier est en **français** (classes, méthodes, variables, commentaires, libellés, messages). Les noms imposés par PHP, FlightPHP, PDO, Bootstrap, JavaScript, CSS et SQL restent en anglais.
- Pas d'accents dans les identifiants, noms de fichiers, URLs, clés JSON et colonnes.
- `declare(strict_types=1);`, PSR-12 (4 espaces), une classe par fichier, méthodes courtes.
- SQL : requêtes préparées uniquement, jamais de valeur concaténée, tri en liste blanche.
- Vues : toute valeur affichée passe par `e()`. JS : `textContent` ou éléments créés, jamais `innerHTML` avec des données.
- Accessibilité : `lang="fr"`, `<label>` pour chaque champ, focus visible, statut par texte + icône, messages dans une zone `aria-live`.

## Git

- Branches : `main` (stable), `dev` (intégration), `feature/b1-<étape>-<sujet>` et `feature/b2-<étape>-<sujet>`.
- Une branche par étape, créée depuis `dev` à jour. **Un commit par étape**, avec le message exact de la section G, puis une Pull Request vers `dev` relue par l'autre membre et fusionnée en « Squash and merge ».
- Messages en français clair, à l'infinitif, ≤ 60 caractères (ex. `Créer la connexion et la déconnexion`).
- Avant commit : vérifications de l'étape, `php -l`, `tests/smoke_b*.sh` sans régression, `git status` sans fichier parasite.
- Jamais de `vendor/`, `config.php`, `.sqlite`, journal, e-mail simulé ni secret dans Git. Jamais de `git push --force` sur `main` ou `dev`.
- Un fichier a un seul propriétaire : `composer.json` et `README.md` appartiennent au Binôme 1.

## Étapes et contrats

- Après C-03 (gel des contrats), toute modification d'un contrat passe par une issue `contrat` validée par les deux membres, puis mise à jour de `docs/contrat_api.md` et de `PLAN_PROJET.md`.
- Le fichier de suivi `docs/Flightphp-Avancement-20260712.md` n'est modifié qu'aux étapes C/I et par des commits `Mettre à jour le suivi d'avancement`, toujours après `git pull`.
