# Leçons apprises

## 2026-12-08 — Page d'erreur vide ou contenu concaténé en FlightPHP
- Timing : runtime + test HTTP / Playwright
- Symptôme : page d'erreur vide, contenu incorrect ou rendu layout concaténé sur 403 / 404 / 500.
- Cause racine : `Flight::render` écrit dans le buffer de sortie et peut entrer en conflit avec `ob_get_clean`, `ob_start`, `Flight::halt` ou une réponse déjà émise.
- Détecteur manquant : tester non seulement le statut HTTP mais aussi le corps rendu ; lire le rendu FlightPHP dans `vendor/flightphp/core`.
- Garde-fou : utiliser `render_error_page()` pour rendre hors flux, capturer `page()`, envoyer `Flight::halt($code, $html, $exit)` ; tester `/403`, `/404`, `/500`, route inconnue, id inexistant, POST CSRF.

## 2026-12-08 — `http_response_code` ne change pas le statut FlightPHP
- Timing : test HTTP
- Symptôme : page d'erreur affichée avec statut `200`, ou `422` non renvoyé.
- Cause racine : FlightPHP possède sa propre réponse ; `http_response_code` PHP ne pilote pas `Flight::response`.
- Détecteur manquant : vérifier `curl -i`, `%{http_code}`, `requests.status_code`, `Flight::response()->status()`.
- Garde-fou : remplacer `http_response_code(...)` par `Flight::response()->status(...)` ; relire `vendor/flightphp/core/flight/net/Response.php` ; tester les codes réels `303`, `403`, `404`, `422`, `500`.

## 2026-12-08 — 404 FlightPHP : ne pas seulement rendre une vue
- Timing : runtime + test
- Symptôme : route inconnue ou identifiant inexistant sans page complète ou sans statut 404 réel.
- Cause racine : `Flight::render('404')` ne suffit pas ; `notFound` FlightPHP répond un message générique si non remappé.
- Détecteur manquant : tester route inconnue, `/admin/customers/99999`, `/admin/products/99999`, `/admin/orders/99999`, `/admin/categories/99999`, pas seulement `/404`.
- Garde-fou : `$app->map('notFound', ...)` + `render_error_page(404, 'errors/404', [], false)` ; contrôleurs `getById() === null` → `notFound()` + 404.

## 2026-12-08 — Contraste de texte insuffisant sur token gris
- Timing : test rendu + accessibilité
- Symptôme : texte atténué, libellés tableau, métadonnées sous le seuil WCAG.
- Cause racine : `--ink-muted` `#948779` sur fond clair `#f5f0e7` / `#fffdf9`, ratio mesuré < 4,5:1.
- Détecteur manquant : analyse automatique de chaque nœud rendu + contraste calculé sur fond effectif, pas seulement palette souhaitée.
- Garde-fou : `--ink-muted` `#77695b`, réexécuter scan contraste WCAG 4,5:1 normal / 3:1 grand + contrôle badge / sidebar ; ne pas se fier à l'impression visuelle.

## 2026-12-08 — Overflow horizontal responsive des groupes de filtres
- Timing : test navigateur
- Symptôme : scrollbar horizontal page + élément `.period-switch` hors viewport en mobile.
- Cause racine : `inline-flex` + `white-space: nowrap`, largeur supérieure au conteneur.
- Détecteur manquant : `document.documentElement.scrollWidth <= innerWidth`, offenders `getBoundingClientRect`, screenshots, tests 375 / 768 / 1024 / 1440.
- Garde-fou : `max-width: 100%`, `overflow-x: auto`, items `flex: 0 0 auto`, vérifier scroll interne sans overflow body.

## 2026-12-08 — Valider le scénario réel, pas seulement le statut
- Timing : test
- Symptôme : test initial rouge alors que l'app fonctionne, fausse page vérifiée, KPI pris pour la mauvaise colonne, mauvais compte testé pour une action autorisée, mauvais produit choisi.
- Cause racine : test mal ciblé ou scénario mal compris ; ne pas corriger l'appli pour un test faux.
- Détecteur manquant : rejouer le checklist réelle ; inspecter `$_POST`, routes, permissions, ids, markup, base SQLite après action.
- Garde-fou : scénario complet s'inscrire → client erreur → correction → commande deux lignes → filtre + tri + détail → action interdite → suppression + liens → tableau + cohérence → changement mot de passe ; reset `php bin/install.php --force`, sans inventer de résultat.

## 2026-12-08 — Suivi : vérifier les affirmations déjà écrites
- Timing : relecture + test + commit
- Symptôme : tracker rempli mais classes inexistantes, sources invalides, périmètre inventé, statuts trop optimistes.
- Cause racine : documentation écrite depuis mémoire ou intention, pas relecture code + vérification.
- Détecteur manquant : `git diff`, `git status`, `git log`, `git diff --check`, `find app bin -name '*.php' -exec php -l {} \;`, tests, sources HTTP, `grep` classes, `git diff --name-only --diff-filter=A`, scan secrets + fichiers interdits.
- Garde-fou : ne cocher `[x]` que le vérifié ; marquer explicitement test externe / membre 2 / push / rename / source relecture comme non réalisés si nécessaire ; baseline + docs reset + DB remise au jeu de démonstration.

## 2026-12-08 — Branches feature séparées sans `git add -A`
- Timing : commit + merge
- Symptôme : risque commit fourre-tout, travail d'autrui embarqué, hunks mélangés, `database.db` versionné, secrets ou artifacts commités.
- Cause racine : arbre de travail combiné + ajout large sans scinder par lot + vérifier propriétaire.
- Détecteur manquant : `git status --short`, `git diff`, `git diff --cached`, `git diff --check`, liste `git ls-files`, scan `.env`, `config.php`, `.sqlite`, `.db`, `.gitignore`, backup avant scission.
- Garde-fou : sauvegarder `git diff` + arbre ; branches `feat/<sujet>` depuis `dev` ; `git add <chemins>` ciblés uniquement ; commits FR `feat`, `fix`, `docs`, `chore`, `refactor`, `test`, `style`, `build`, `perf`, `ci` ; merge `--no-ff` `feat→dev`, `dev→main` ; relire chaque hunk ; `git rm --cached <chemin>` pour legacy tracké si requis ; `git reset` mixed (non `git reset --hard`) pour rescinder sans perte.


## 2026-12-11 — Remplacement global qui touche une autre fonction
- Timing : test de régression
- Symptôme : modification d'un brouillon en erreur 500, variable `$userId` indéfinie.
- Cause racine : un remplacement de texte identique a été appliqué à deux fonctions, dont une qui n'utilise pas les mêmes variables.
- Détecteur manquant : relire `git diff` de chaque hunk et lancer la suite complète (65 contrôles) après chaque lot, pas seulement le nouveau test.
- Garde-fou : ajouter du contexte (signature de la fonction) dans chaque remplacement ; après correction, relancer les anciens tests + les nouveaux tests niveau 3.
