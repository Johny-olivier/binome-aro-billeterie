# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Johny-olivier |
| ETU 1 (numéro étudiant du membre 1) | ETU004282 |
| Membre 2 (nom, prénom) | hectorfresh |
| ETU 2 (numéro étudiant du membre 2) | ETU4275 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | binome-aro-gargotte |
| Adresse du dépôt Git | https://github.com/Johny-olivier/binome-aro-gargotte.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 08/12/2026 |
| 2 | Environnement installé | En cours | 08/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 08/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | 08/12/2026 |
| 5 | Modèle de données et base SQLite | Terminé | 08/12/2026 |
| 6 | Première entité de bout en bout (clients) | Terminé | 08/12/2026 |
| 7 | Authentification et rôles | Terminé | 08/12/2026 |
| 8 | Maquettes et retours visuels | Terminé | 08/12/2026 |
| 9 | Jalon de fin de séance | Terminé | 08/12/2026 |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** B1 (ETU004282) : dépôt, `.gitignore`, règles, structure et premier commit. B2 (ETU4275) : clone et branche d'essai, dès que le remote est disponible.

**Difficultés rencontrées :** Aucune blocante ; vérification `gh repo view` + `gh api .../collaborators`. Le dépôt est renommé `binome-aro-gargotte`, l'ancienne adresse GitHub redirige. Travail session organisé en branches `feat/<étape>-<sujet>` depuis `dev`, commits FR, merge `dev` puis `main` ; aucun push effectué dans cette session.

---

## Étape 2 : Environnement

- [x] PHP installé (version : PHP 8.3.6)
- [x] Composer installé (version : Composer 2.7.1)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`, `sqlite3` aussi présente)
- [ ] Environnement identique ou comparable chez les deux membres : non vérifiable dans cette session ; local vérifié PHP 8.3.6 + `pdo_sqlite`.

**Difficultés rencontrées et solutions trouvées :** Projet initialement billetterie / GargoteApp ; contenu Gargotte retrouvé sur `main` ; `origin/dev` abandonnée. Travail repris depuis `main`, pas de cherry-pick billetterie. Strict types + FlightPHP render + réponses explicites corrigés ; login hors page 404 `Flight::halt` ; statuts FlightPHP `response()->status`. FlightPHP `notFound` + router + sortie buffering inspectés dans `vendor/flightphp/core`.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : squelette `flightphp/skeleton` (minimal non retenu)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur envoie méthode + URL + éventuels champs ; FlightPHP compare à `$router`, applique `AuthMiddleware` + `SecurityHeadersMiddleware`, appelle le contrôleur ; le contrôleur valide + consulte `Model` + rend `views` + flash ou redirige ; réponse HTML / 303 / 403 / 404 / 422 revient au navigateur. Les actions POST sont CSRF + serveur ; les écritures validées finissent Post/Redirect/Get.

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres — membre 1 OK ; relecture membre 2 non vérifiable dans cette session
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous + `docs/RECHERCHE.md`)
- [x] Réponses aux pistes de recherche commencées + `docs/RECHERCHE.md` sourcé

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir la page de connexion | Oui | Oui | Oui | Oui |
| Se connecter / s'inscrire | Oui | Oui | Oui | Oui |
| Voir le tableau de bord | Non | Non | Oui | Oui |
| Créer / modifier un client | Non | Oui | Oui | Oui |
| Supprimer / restaurer un client ; purge définitive si aucune commande | Non | Non | Supprimer/restaurer | Oui |
| Voir les produits (carte) | Non | Oui | Oui | Oui |
| Créer / modifier un produit | Non | Non | Oui | Oui |
| Créer une commande ; modifier son brouillon | Non | Ses commandes | Toutes + accès gestionnaire | Oui |
| Changer statut (validation/livraison) ; annuler une commande | Non | Non | Oui | Oui |
| Supprimer définitivement une commande | Non | Non | Non | Non |
| Gérer les comptes ; modifier les rôles | Non | Non | Non | Oui |
| Modifier son rôle depuis son profil | Non | Non | Non | Non |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Comment stocker un mot de passe en sécurité ? | Hachage `password_hash(PASSWORD_BCRYPT)` + `password_verify`, pas de clair, pas de renforcement artificiel, limitation des tentatives, mot de passe actuel avant changement sensible ; pas de secret Git. | OWASP Password Storage https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html ; PHP `password_hash` https://www.php.net/manual/en/function.password-hash.php |
| Session ou jeton : quelle différence ? | Session serveur + cookie opaque `httponly`, `samesite=Lax`, `secure` HTTPS, `strict_mode`, `use_only_cookies`, régénération, expiration inactivité + absolue. Jeton signé transporte des revendications ; expiration/révocation/secret requis ; session vs état. | OWASP Session Management https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html ; OWASP Authentication https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html |
| Authentification et autorisation : quelle différence ? Où vérifier les droits ? | Authentification = identité ; autorisation = permission. Vérifications `require_login`, `require_manager`, `require_admin`, `require_order_access`, `is_manager`, `is_admin`, rôles en liste blanche + propriété + état + CSRF **côté serveur**, pas seulement menu/bouton ; tentative par identifiant refusée. | OWASP Authorization https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html ; FlightPHP Security https://docs.flightphp.com/learn/security |
| Que désigne une route ? Comment traiter une adresse inexistante ? | Route = méthode + schéma + gestionnaire ; groupes + `@id` + middleware. Adresse inconnue → 404 humaine ; id inexistant/supprimé → 404 ; refus → 403 ; erreur → 500 sans détail. Post/Redirect/Get, fil d’Ariane, retour + contexte. | FlightPHP Routing https://docs.flightphp.com/learn/routing ; NN/g Breadcrumbs https://www.nngroup.com/articles/breadcrumbs/ ; Post/Redirect/Get https://en.wikipedia.org/wiki/Post/Redirect/Get |

Détails + sources complémentaires + autres pistes (liste, détail, formulaire, suppression, tableau de bord, profil, retour, design, N+1, recherche/filtres/tri) : `docs/RECHERCHE.md`.

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (`docs/MODELE_DONNEES.md`, Mermaid ER)
- [x] Fichier `schema.sql` écrit (`base/schema.sql`)
- [x] Fichier `seed.sql` avec des données de démonstration (`base/seed.sql`)
- [x] Base SQLite créée à partir des scripts (`php bin/install.php`, `php bin/install.php --force`)
- [x] Connexion PDO fonctionnelle (`PdoWrapper`, SQLite, `PRAGMA foreign_keys`, `busy_timeout`, `integrity_check`, `foreign_key_check`)

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :** User, Customer, Category, Product, Order, OrderLine. Clés PK/FK ; `UNIQUE`, `CHECK`, `NOT NULL`, `COLLATE NOCASE`, FK `ON DELETE RESTRICT`, `order_lines.order_id ON DELETE CASCADE`, index. `deleted_at` customers/categories/products. `orders.status` `draft|validated|delivered|cancelled` ; `order_lines.unit_price` recopié ; total recalculé transaction. Voir `docs/MODELE_DONNEES.md`.

**Difficultés rencontrées :** Legacy squelette + schémas `base/produit.sql`, `database/schema.sql`, `database/database.db`, vues obsolètes retirés ; SQLite ignore + untrack `database.db` ; `base/schema.sql` + `base/seed.sql` canoniques. `PDO::query` vs `PdoWrapper`, erreurs explicites, rendu strict.

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Pagination | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Détail | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Modification | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Suppression avec confirmation | [x] | 08/12/2026 | Johny-olivier (ETU004282) |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :** Contrôleurs FlightPHP séparés `CustomerController`, modèle PDO `CustomerModel`, vues `customers/*`, helpers partagés. Requêtes préparées + tri liste blanche + échappement `e()`, validation serveur + CSRF + rôles, erreurs `$errors`, `$values`, `field_*`, flash + Post/Redirect/Get, 404 + 403, rendu `.table-wrap` + `.pagination`, client + commandes + purge règles. Modification/suppression/restauration purge aussi vérifiées.

**Détail par fonction :** Liste triée/recherchée/filtrée + pagination + corbeille + état vide + responsive; Pagination serveur + `paginate`, `COUNT`, `LIMIT/OFFSET`, params conservés; Fiche + données liées + historique + stats + actions + fil d’Ariane + 404 id inexistant; `getById` null → `notFound` 404 humaine ; test `/admin/customers/99999`, autres ids, adresses inconnues; Nom 2–100 + téléphone + e-mail + CSRF + erreurs proches + saisie + 422 + anti double + tests; Mise à jour après vérification + données renvoyées + conflit + succès + erreurs + accès; Confirmation POST CSRF + `deleted_at` + restauration + purge admin + données liées + confirmation testée.

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Connexion avec mot de passe haché | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Déconnexion | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Protection des pages selon le rôle | [x] | 08/12/2026 | Johny-olivier (ETU004282) |
| Contrôle des droits sur chaque route | [x] | 08/12/2026 | Johny-olivier (ETU004282) |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :** Requête `/admin/orders/4`, `/admin/orders/99999`, `/admin/customers/1/purge`, `/admin/users`, accès commande d'un autre, POST CSRF absent, transition interdite, injection `role`, `is_admin`, `user_id`, `id`, `password`, `deleted_at`, mauvais mot de passe, tentative création produit/catégorie/client suppression selon rôle. Résultat : **refus serveur clair `/403`, `/404`, `422` ; message connexion « Trop de tentatives » après 5 échecs ; aucune élévation ni mutation interdite ; aucun accès données d'autrui hors droits.** Comptes `serveur`, `serveuse`, `gerant`, `admin`.

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt (`docs/maquettes/`, `docs/MAQUETTES.md`)
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** Charte `docs/CHARTE_GRAPHIQUE.md`. Palette terracotta `#b4452e` + crème `#f5f0e7` + noir chaud `#211c18`, accents vert/amber/rouge ; sidebar sombre ; pas violet-bleu. **Manrope** embarquée (Latin + Latin-ext + OFL) pour toutes les pages, titres + corps ; `--font-body`, `--font-display`. Boutons `.btn--primary`, `.btn--secondary`, `.btn--danger` ; `.panel`, `.field`, `.custom-select`, `.table-wrap`, `.kpi`, `.chart`, `.badge`, `.flash`, `.breadcrumb`, `.empty-state`, `.confirm-card`, `.mobile-nav`, `.auth-card`. Grille 4 px, espacement, rayons, ombres, motion. Contrôle contraste mesuré + rendu 375/768/1024/1440.

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible (branches feature `feat/*`, merge `dev`, `main`, French `feat/fix/docs/...`, aucun push)
- [x] `README` expliquant comment installer et lancer le projet + comptes de démonstration
- [x] Base SQLite créée par script + `schema.sql` + `seed.sql`
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit :** SHA local `13821f9ae551051765246cf5e92ede92f7ba08d2` (branche `feat/suivi-avancement`, non poussé) ; adresse distante après push : https://github.com/Johny-olivier/binome-aro-gargotte/commit/13821f9ae551051765246cf5e92ede92f7ba08d2

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 08/12/2026 | Session complète | Inspection Gargotte `main`, refonte FlightPHP + sécurité + clients + produits + catégories + commandes + dashboard + profil + comptes + CSS/JS + Manrope + docs + tests + reset + branches Git. | Push/PR, test externe, vérification membre 2, relecture humaine sources, screenshot inspection (modèle sans vision), niveau 3. | Aucun blocage technique rencontré ; test externe non disponible. |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 (Johny-olivier / ETU004282) | Session complète codage, tests, docs, Git ; contributions member 1 vérifiées localement. |
| Membre 2 (hectorfresh / ETU4275) | Accès dépôt vérifié `gh api collaborators` ; contributions dans cette session **non vérifiables**, rien inventé. |

---

## Bilan du binôme

**Points réussis :** Application complète Gargotte niveau 1 + niveau 2, sécurité, rôles, CRUD clients/produits/catégories, commandes multi-lignes + total + statuts + annulation, listes server-side + recherche + tri + filtres + pagination + corbeille + restauration + purge conditionnelle, tableau de bord + période + graphique + cohérence, profil + mot de passe + accès admin, UX + design + Manrope, DB recreate + démo + docs + tests + Git branching. **Tests :** `find app bin` lint OK ; installer + checks ; suite 65 + catégorie + perf + Playwright + contraste + responsive + injection rôle + état vide + erreurs + CSRF ; **aucune erreur restante connue**. DB remise au jeu de démonstration propre.

**Difficultés principales du projet :** Legacy contradictoire Billeterie/BilleterieApp vs Gargotte ; repo `dev` abandonnée ; FlightPHP v3 output buffering + `notFound` + `halt` + response status ; `PdoWrapper` ; rendu CSRF + validation ; SQLite order + totals + transitions ; responsive `.period-switch` overflow ; contraste `--ink-muted` ; font Manrope embarquée ; Git worktree combiné à scinder par lots + vérifier hunks + backup.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** routes GET/POST + patterns + middleware + query/form/CSRF + session + rôle + propriété + 403/404 + Post/Redirect/Get + validation + échappement + SQLite prepared + FK + transaction + tris/filtres/pagination + soft delete + données liées + totaux + dashboard + rendu accessible + responsive.

**Points à reprendre avec l'enseignant :** Confirmation test externe + relecture sources + vérification membre 2 + rename remote + push/PR `dev`→`main` si souhaité + niveau 3 (reset password, AuditLog, historique) + couverture automatisée PHPUnit + comparaison rendu visuel (modèle sans image) + discussion choix catégorie purge + clarifier conflit CONTRIBUTING vs consignes session + PLAN_PROJET absent.
