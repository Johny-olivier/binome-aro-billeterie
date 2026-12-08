# Note de recherche — Gargotte

Réponses courtes (3 à 5 lignes par piste), sources consultées vérifiées. Les choix techniques sont justifiés. Les données de démonstration et les mesures citées proviennent de tests réels menés sur ce dépôt le **08/12/2026** ; rien n'est inventé. Les pistes explicitement non réalisées sont signalées comme telles.

Contexte choisi : **gargote**. Application web FlightPHP 3 + SQLite + PHP 8.3 + HTML/CSS/JS natif ; police Manrope ; pas de service externe, pas de Bootstrap ; rendu serveur avec échappement `e()` ; requêtes préparées.

## Authentification

### Inscription, connexion, déconnexion, réinitialisation du mot de passe

**Réalisé.** Inscription publique (rôle `utilisateur`), connexion par e-mail + mot de passe, déconnexion POST avec CSRF ; comptes démo fournis ; mot de passe haché `password_hash(PASSWORD_BCRYPT)`, vérifié `password_verify` ; limitation à 5 tentatives / 10 minutes par session ; messages d'erreur génériques ; session régénérée à la connexion et à la déconnexion ; timeouts inactivité 30 min / maximum 8 h. **Réinitialisation du mot de passe par e-mail : non réalisée** (niveau 3 selon le cahier des charges ; nécessite un canal d'envoi, jeton expirable à usage unique, invalidation après usage).
Sources : OWASP Password Storage Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html ; OWASP Forgot Password Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html ; PHP `password_hash` https://www.php.net/manual/en/function.password-hash.php

### Comment stocker un mot de passe en sécurité ?

Ne jamais stocker ni journaliser le clair ; utiliser une fonction dédiée de hachage à facteur de coût (`password_hash`, bcrypt ici), un sel géré par la bibliothèque, `password_verify`, une normalisation minimale (pas de troncature arbitraire), et une politique de mots de passe raisonnable sans renforcement artificiel. Limiter les tentatives, verrouiller le transport (HTTPS), exiger la vérification de l'ancien mot de passe pour le changer et éviter les messages indiquant si l'e-mail existe.
Source : OWASP Password Storage Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html ; OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html

### Session ou jeton : quelle différence ?

**Session serveur choisie.** Le cookie ne contient qu'un identifiant de session opaque et aléatoire ; les données restent côté serveur ; le cookie est `httponly`, `samesite=Lax`, `secure` sur HTTPS, `strict_mode`, `use_only_cookies` ; session régénérée, expiration inactivité + absolue, session vidée à la déconnexion. Un jeton (JWT par exemple) transporte des revendications signées, convient aux API sans état mais demande expiration courte, révocation ou stockage serveur, protection de secret, validation signature/`aud`/`iss`, et CSRF reste requis pour les cookies.
Source : OWASP Session Management Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html ; OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html

## Autorisation

### Authentification et autorisation : quelle différence ? Où vérifier les droits ?

Authentification = qui est la personne ; autorisation = ce qu'elle a le droit de faire. Le contrôle n'est **jamais** seulement dans l'interface (masquer un bouton ne protège rien) : `require_login`, `require_manager`, `require_admin`, `require_order_access`, `is_manager`, `is_admin` sont appliqués **côté serveur sur chaque route et chaque action**, y compris accès par identifiant. Utilisateur = propres commandes + clients + profil ; gestionnaire = + tableau de bord, commandes de tous, clients, produits, catégories, corbeille, changements de statut ; administrateur = + comptes, suppression définitive ; visiteur = connexion/inscription seulement. CSRF vérifié sur chaque POST.
Source : OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html ; OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html ; FlightPHP Security https://docs.flightphp.com/learn/security

### Droits par rôle

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir la connexion / s'inscrire | Oui | Oui | Oui | Oui |
| Espace connecté + profil | Non | Oui | Oui | Oui |
| Changer son nom, e-mail (mot de passe actuel si e-mail), mot de passe | Non | Oui | Oui | Oui |
| Voir les produits (carte) et catégories pour composer une commande | Non | Oui | Oui | Oui |
| Créer / modifier les produits et catégories | Non | Non | Oui | Oui |
| Voir / créer des clients ; modifier un client | Non | Oui | Oui | Oui |
| Supprimer (corbeille) un client, un produit, une catégorie + restaurer | Non | Non | Oui | Oui |
| Suppression définitive d'un client, produit, catégorie (si données liées absentes) | Non | Non | Non | Oui |
| Voir les commandes | Non | Seulement les siennes | Toutes | Toutes |
| Créer une commande ; modifier son brouillon | Non | Les siennes | Toutes les siennes + accès gestionnaire | Toutes |
| Un utilisateur modifie-t-il une commande d'un autre ? | Non | Non | Autorisé (gestionnaire) | Autorisé |
| Changer statut (brouillon → validée → livrée) ; annuler (brouillon/validée) | Non | Non | Oui | Oui |
| Tableau de bord + indicateurs + période | Non | Non | Oui | Oui |
| Gérer les comptes (créer, rôle, consulter) | Non | Non | Non | Oui |
| Modifier son propre rôle depuis son profil | Non | Non | Non | Non |

**Test réalisé** : compte `serveur@gargotte.fr` — accès refusé (`/403`, clair, sans détail technique) sur tableau de bord, création produit, catégories, comptes, suppression client, commande d'un autre (identifiant changé dans l'adresse, tentative d'action interdite) ; accès autorisé aux commandes propres ; contrôles serveur renvoient 403 même sans menu visible. Les transitions de statut interdites sont refusées (« Ce changement de statut n'est pas autorisé. »). Suite automatisée : 65 vérifications HTTP + test navigateur complet, 0 échec.

## Navigation

### Menu, une adresse par écran, page introuvable, fil d'Ariane, retour, refresh

Menu adapté au rôle (gestionnaire vs utilisateur vs administrateur) ; petite navigation mobile ; `/`, `/login`, `/register`, `/logout`, `/403`, `/404`, `/admin/dashboard`, `/admin/customers[…]`, `/admin/categories[…]`, `/admin/products[…]`, `/admin/orders[…]`, `/admin/profile[…]`, `/admin/users[…]`, une adresse par écran ; `notFound` renvoie une page 404 claire ; `/403` accès refusé ; `/500` erreur serveur sans détail. **Fil d'Ariane** rendue par `breadcrumbs()` sur les listes, détails, formulaires, confirmations. **Post/Redirect/Get** après chaque action réussie (`Flight::redirect`, 303) ; retour arrière + rafraîchissement sans renvoi accidentel ni perte de contexte ; paramètres de liste conservés dans l'adresse.
Sources : FlightPHP Routing https://docs.flightphp.com/learn/routing ; FlightPHP Middleware https://docs.flightphp.com/learn/middleware ; NN/g Breadcrumbs https://www.nngroup.com/articles/breadcrumbs/ ; Post/Redirect/Get https://en.wikipedia.org/wiki/Post/Redirect/Get

### Que désigne une route ? Comment traiter une adresse inexistante ?

Route = association méthode HTTP + schéma d'adresse → gestionnaire (`$router->get/post(...)`, `@id:[0-9]+`, groupes `/admin`, middleware `AuthMiddleware` + `SecurityHeadersMiddleware`). Adresse inconnue (ou identifiant inexistant / supprimé) → `Flight::notFound()` ou `notFound()` contrôleur → page 404 humaine + statut HTTP réel 404, jamais détail technique ; mauvais rôle → 403 ; erreur serveur → 500 générique + journal serveur `storage/logs`.
Sources : FlightPHP Routing https://docs.flightphp.com/learn/routing ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

## Liste

### Tri par colonne (côté serveur), recherche avec délai, filtres, paramètres conservés, message vide

**Tri + filtre + recherche + pagination entièrement côté serveur** : `ORDER BY` colonne en liste blanche + `ASC`/`DESC`, `WHERE`, `LIKE` échappé (`ESCAPE '\'`, `%`/`_` neutralisés), `COUNT` + `LIMIT ? OFFSET ?` ; le tri s'applique à **l'ensemble des données filtrées**, pas seulement à la page ; paramètres `sort`, `direction`, `page`, `search`, filtres (`statut`, `client`, `du`, `au`, `categorie`, `corbeille`, `tri`, `ordre`, `par_page` selon listes) conservés dans l'URL. **Recherche avec délai** : JS `data-search-debounce`, 550 ms, `requestSubmit`, repli sans JS. **État vide** explicite + consigne + action ; filtres non cumulables sans résultat proposent de réinitialiser.
Sources : SQLite SELECT (ORDER BY, LIMIT, OFFSET, WHERE) https://www.sqlite.org/lang_select.html ; SQLite expression `LIKE` https://www.sqlite.org/lang_expr.html#like ; MDN `debounce` https://developer.mozilla.org/en-US/docs/Glossary/Debounce ; NN/g `https://www.nngroup.com/articles/card-sorting-definition/` ; Material Empty States https://material.io/design/communication/empty-states.html

### Pagination côté client ou serveur ? Comment trier et filtrer sans tout charger ?

**Pagination côté serveur.** La base ne renvoie que la page demandée ; le total vient d'une requête `COUNT` séparée filtrée ; `paginate()` calcule `total`, `pages`, `page`, `offset`, `per_page`, `from`, `to` ; `pagination_links()` affiche numéros + liens conservant les filtres + premier/précédent/suivant/dernier + ellipses ; page invalide ramenée dans les bornes. Côté client, trier/filtrer déjà chargé n'a de sens que pour de très petites tables et masque les données absentes. Chargement mémoire borné ; index SQLite sur les colonnes de tri, recherche et filtres (`idx_customers_name`, `idx_orders_created`, `idx_orders_status`, `idx_products_name`, `idx_products_category`, `idx_orders_customer`, `idx_orders_user`, `deleted_at`…).
Source : SQLite SELECT https://www.sqlite.org/lang_select.html ; SQLite indexes https://www.sqlite.org/lang_createindex.html

**Test avec grand nombre de lignes.** Base test : 1 000 clients `Client Perf n` ajoutés au jeu de démonstration (1 010 au total), PHP 8.3 + SQLite local. `GET /admin/customers` ~15 ms ; `?search=Perf` ~6 ms ; `?search=Perf&page=10` ~4 ms ; `?tri=name&ordre=desc` ~8 ms ; combinaison `search + tri + filtre + page + par_page=50` ~5 ms (mesures indicatives locales, machine de développement, cache chaud ; pas de benchmark exhaustif). Tri lexicographique SQLite vérifié (`Client Perf 1`, `Client Perf 10`, `Client Perf 100`…). Base remise au jeu de démonstration propre après test.

## Détail

### Données liées, historique, actions possibles, retour, N+1, identifiant inexistant, données sensibles

**Client** : coordonnées + stats (nombre de commandes, chiffre d'affaires, panier moyen, dernière commande) + historique (`forCustomer`, limite 8, restreint aux commandes propres pour utilisateur) + actions permises. **Produit** : catégorie, prix, stock, description, commandes récentes (`recentForProduct`, limite 6, restreintes) + actions gestionnaire/admin + corbeille. **Commande** : client, lignes (produit, quantité, `unit_price`, sous-total), total, statut, créateur, horodatages + transitions permises + annulation + brouillon modifiable + liens. **Catégorie** : produits comptés, blocage si produits rattachés. **Retour vers la liste** + fil d'Ariane.
**Problème N+1** : charger N objets puis une requête supplémentaire par objet pour chaque relation coûte N+1 ; ici jointures (`JOIN customers`, `JOIN products`, `JOIN order_lines`) et requêtes groupées / préchargement explicites ; aucune hydratation paresseuse implicite. **Rendu serveur** ne charge que les données affichées.
**Identifiant inexistant** : `getById` renvoie `null` ; contrôleurs renvoient 404 humaine ; suppression logique : données déjà en corbeille renvoyées 404 pour utilisateur non gestionnaire, accessible gestionnaire/admin selon droits ; commande annulée reste consultable mais ne peut plus évoluer. **Données sensibles** : `password`, `current_password`, jetons CSRF jamais réaffichés en clair ; sorties échappées ; erreurs sans détail technique.
Sources : Laravel Eager Loading / problème « N + 1 » https://laravel.com/docs/eloquent-relationships#eager-loading ; Martin Fowler Lazy Load https://martinfowler.com/eaaCatalog/lazyLoad.html ; SQLite Foreign Keys https://www.sqlite.org/foreignkeys.html ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

## Formulaire

### Validation côté serveur (au moins aussi stricte que client), messages près du champ, saisie conservée, anti double envoi, règles par formulaire

Champs typés (`email`, `number`, `password`, `date`, `textarea`, `select` + select personnalisé accessible + validation native HTML5 + attributs `required`, `min`, `max`, `maxlength`, `minlength`, `step`, `pattern`), **validation serveur refaite intégralement** (mêmes contraintes + contraintes DB `CHECK`, `UNIQUE`, `NOT NULL`, FK, transactions) ; entrées trimées, taille limitée, numériques contrôlés, entiers contrôlés, listes blanches (rôles, statuts, catégories existantes, produits disponibles), e-mail `filter_var`, prix `0..99 999`, stock `0..99 999`, quantités `1..99`, total produit par produit plafonné à 99, max 30 lignes, montants recalculés serveur, `unit_price` recopié. Erreurs `$errors['champ']`, `field_class`, `field_error`, `field_describedby`, `aria-invalid`, `aria-describedby`, messages clairs en français, champ concerné marqué, **valeurs `$values`/`old_value` renvoyées**, code HTTP 422. `_token` CSRF `hash_equals`. **Anti double envoi** : JS `form[data-loading]` désactive le bouton + libellé `data-loading-label`, `aria-busy`, Post/Redirect/Get après succès.
Sources : OWASP Input Validation Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html ; MDN Form Validation https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation ; WCAG Error Identification https://www.w3.org/WAI/WCAG21/Understanding/error-identification.html ; WCAG Labels or Instructions https://www.w3.org/WAI/WCAG21/Understanding/labels-or-instructions.html ; Post/Redirect/Get https://en.wikipedia.org/wiki/Post/Redirect/Get ; NN/g Error Messages https://www.nngroup.com/articles/error-message-guidelines/

### Où valider les données ? Qui valide en dernier : le client ou le serveur ?

Filtrage/UX côté client pour aider tôt (types, `required`, aperçus, calculs d'affichage) **et revalidation complète côté serveur** ; **le serveur est l'autorité finale**, il ne fait jamais confiance aux données reçues, recalcule prix et totaux, revérifie droits + CSRF + état actuel en base + transitions + conflits (e-mail unique, catégorie portant déjà le nom, produit encore disponible, commande toujours en brouillon…). Messages serveur sans fuite technique.
Source : OWASP Input Validation Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html ; MDN Form Validation https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation

**Règles par formulaire (toutes + erreurs affichées près du champ, saisie conservée, vérification serveur, anti double envoi, CSRF) :**

| Formulaire | Règles de validation | Message d'erreur affiché (exemples) |
|---|---|---|
| Connexion | e-mail valide ; mot de passe requis ; compte + `password_verify` ; 5 tentatives / 10 min ; session régénérée | « Adresse e-mail ou mot de passe incorrect. » ; « Saisissez une adresse e-mail valide. » ; « Trop de tentatives… » |
| Inscription | nom 2–80 ; e-mail valide + unique + ≤190 ; mot de passe ≥8 + confirmation identique ; rôle forcé `utilisateur` ; `_token` | « Le nom doit contenir entre 2 et 80 caractères. » ; « Cette adresse e-mail est déjà utilisée. » ; « Les deux mots de passe ne correspondent pas. » |
| Client (création/modification) | nom 2–100 ; téléphone vide ou 6–30 caractères `[0-9 +().-]` ; e-mail vide ou valide + ≤190 ; CSRF ; accès connecté ; suppression logique séparée | « Le nom doit contenir entre 2 et 100 caractères. » ; « Saisissez un numéro de téléphone valide… » ; « Saisissez une adresse e-mail valide. » |
| Catégorie (création/modification) | nom 2–60 ; pas de doublon `COLLATE NOCASE UNIQUE`, insensible à la casse, inclut corbeille ; CSRF ; gestionnaire ; suppression bloquée si produits rattachés | « Le nom doit contenir entre 2 et 60 caractères. » ; « Une catégorie porte déjà ce nom. » ; « Impossible de supprimer… » |
| Produit (création/modification) | nom 2–120 ; `category_id` >0 + catégorie active ; description ≤500 ; prix numérique 0–99 999, 2 décimales, virgule acceptée ; stock entier 0–99 999 ; CSRF ; gestionnaire ; prix `CHECK(price >= 0)`, stock `CHECK(stock >= 0)`, FK catégorie | « Choisissez une catégorie. » ; « Saisissez un prix valide entre 0 et 99 999. » ; « Saisissez un stock entier entre 0 et 99 999. » |
| Commande (création/modification brouillon) | `customer_id` >0 + client actif ; ≥1 ligne ; ≤30 lignes ; produit présent + actif + non supprimé ; quantité `1..99` ; même produit cumulé ≤99 ; ligne vide ignorée si entièrement vide ; statut reste brouillon ; total recalculé transaction ; CSRF ; accès propriétaire ou gestionnaire ; `UNIQUE(order_id, product_id)` fusionné | « Choisissez un client. » ; « Ajoutez au moins une ligne. » ; « Ce produit n'est plus disponible. » ; « Indiquez une quantité entre 1 et 99. » ; « La quantité totale d'un même produit ne peut pas dépasser 99. » |
| Changement statut commande | statut connu + transition `draft→validated`, `validated→delivered` ; annulation séparée `draft`/`validated→cancelled` ; CSRF ; gestionnaire ; commande existante + état actuel | « Ce changement de statut n'est pas autorisé. » ; « Cette commande ne peut plus être annulée. » |
| Annulation commande | commande existante ; statut `draft` ou `validated` ; CSRF ; gestionnaire ; confirmation affichant total/client ; aucune restauration | « Cette commande ne peut plus être annulée. » |
| Profil : nom + e-mail | nom 2–80 ; e-mail valide + unique (hors soi) ; changer e-mail exige mot de passe actuel `password_verify` ; CSRF ; **aucun champ `role`, `id`, `password`, `deleted_at` lu depuis le profil** ; rôle non modifiable depuis profil | « Votre profil a été mis à jour. » (succès) ; erreurs nom/e-mail/`current_password`. **Test réalisé** : injection `role=administrateur` dans POST `/admin/profile` → rôle inchangé en base ; rôle séparé `AdminUserController::updateRole` réservé admin. |
| Changement mot de passe profil | ancien mot de passe requis + `password_verify` ; nouveau ≥8 + différent de l'ancien + confirmation identique ; CSRF ; session `session_regenerate_id(true)` | « Le mot de passe actuel est incorrect. » ; «Le nouveau mot de passe doit contenir au moins 8 caractères.» ; «Les deux mots de passe ne correspondent pas.» |
| Création compte (admin) | nom 2–80 ; e-mail valide + unique ; mot de passe ≥8 ; rôle `utilisateur|gestionnaire|administrateur` ; CSRF ; admin ; **aucun champ `role` accepté depuis profil utilisateur** | « Choisissez un rôle valide. » ; « Cette adresse e-mail est déjà utilisée. » ; « Le mot de passe doit contenir au moins 8 caractères. » |
| Changement rôle compte (admin) | compte existant ; rôle en liste blanche ; CSRF ; admin ; protection contre auto-rétrogradation admin + retrait dernier admin | messages clairs « Ce changement de rôle n'est pas autorisé… » ; « Choisissez un rôle valide. » |
| Suppression (client/produit/catégorie + restauration + purge) | confirmation page + POST CSRF ; suppression logique `deleted_at` ; listes/recherches ignorent `deleted_at IS NULL` ; données liées restent intactes ; gestionnaire pour corbeille ; admin purge ; **purge bloquée si données liées** | « … sera placé dans la corbeille… commandes restent intactes. » ; « Suppression définitive » ; « Impossible de supprimer définitivement… » |

## Suppression logique et suppression définitive

**Suppression logique.** `customers`, `categories`, `products` ont `deleted_at`. Suppression normale remplit `deleted_at`, ne supprime pas la ligne ; listes, recherches, tris, filtres, `allActive`, `nameExists` s'adaptent ; produits supprimés retirés de la vente mais commandes passées intactes (`order_lines` conservées, `unit_price` figé, produit encore référencé) ; clients supprimés gardent commandes ; catégorie supprimée seulement si aucun produit (y compris corbeille) n'y reste. **Corbeille** + restauration (gestionnaire) ; `products?corbeille=1`, `customers?corbeille=1`, `categories?corbeille=1`. **Confirmation** obligatoire + formulaire POST + CSRF + droits serveur.
**Suppression définitive** réservée à **l'administrateur** ; **irréversible** ; `forceDelete`. **Données liées :** choix retenu = **blocage** (pas cascade) pour client (si `orders` référence le client), produit (si `order_lines` référence le produit ; `ON DELETE RESTRICT` + contrôle applicatif `hasOrderLines`), catégorie (si `products` référence la catégorie ; `ON DELETE RESTRICT` + contrôle `hasProducts`). Contrôles applicatifs renvoient un message clair avant la FK. `order_lines.order_id` `ON DELETE CASCADE` s'applique seulement à la suppression d'une commande, **non exposée** en suppression applicative. `order_lines` ne sont pas soft-deleted. Les commandes ne sont pas supprimées ; elles sont annulées quand permises. `PRAGMA foreign_key_check` + `PRAGMA integrity_check`.
Source : SQLite Foreign Key Support https://www.sqlite.org/foreignkeys.html ; SQLite PRAGMA `foreign_key_check`, `integrity_check` https://www.sqlite.org/pragma.html ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html ; choix justifié pour conserver l'historique des ventes et ne pas créer d'orphelins.

## Tableau de bord

**Indicateurs retenus** (quatre maxi + détail du jour, pas « trop d'indicateurs ») : chiffre d'affaires (commandes `validated` + `delivered` sur période, hors `draft`/`cancelled`), commandes (total + livrées + revenue + panier moyen `revenue/paid_orders` + renommés), commandes du jour, chiffre d'affaires du jour, livrées du jour, commandes en attente (`draft` + `validated`, toutes périodes snapshot actuel), commandes à traiter + accès rapides + `pending()`. Chiffres affichés avec devise `€`, `money()`, `tabular-nums`, date + période source. **Période choisie** : `jour`, `7j`, `30j`, `mois` (+ défaut 7j, valeur invalide → 7j) ; `from`/`to` calculés serveur, données complètes du jour courant ; `to` = aujourd'hui ; `jour` = aujourd'hui ; `30j` = 29 jours en arrière + aujourd'hui ; `mois` = 1er du mois. **Totaux identiques** aux listes : vérification `OrderModel::summary` vs SQL `SUM/COUNT` vs liste `OrderModel::sum` pour la même période, ex. `128,00 €` tableau de bord + `128,00 €` chiffre d'affaires liste + `153,50 €` montant total liste ; `orders_count`, `delivered_count`, `revenue`, `total`, `paid_orders`, `average_ticket`.

**Graphique** : **barres verticales simples, une barre par jour, montant du chiffre d'affaires**, pas camembert (parts mal comparées), pas ligne lissée inventée ; axe x dates `jj/mm`, valeur affichée, zéro explicite `—`, hauteur relative au max renvoyé, barre minimale pour valeur >0, `role="list"`, `aria-label`, valeur + libellé textuel par point ; libellés accessibles `aria-label` ; **alternative `table.sr-only`** (date, montant, commandes). Type justifié : comparaison quantitative entre périodes temporelles discrètes, magnitude + évolution, jeu petit. **Graphique accessible + sans vente :** `empty-state` si `maxRevenue == 0`, pas de barre inventée.
**Requête SQL principale** (tableau de bord chiffre d'affaires + commandes par période ; `?` = dates ISO `YYYY-MM-DD`) :

```sql
SELECT COALESCE(SUM(CASE WHEN status IN ('validated', 'delivered') THEN total ELSE 0 END), 0) AS revenue,
       COUNT(*) AS orders_count,
       COALESCE(SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END), 0) AS delivered_count,
       COALESCE(SUM(CASE WHEN status IN ('validated', 'delivered') THEN 1 ELSE 0 END), 0) AS paid_orders
FROM orders
WHERE date(created_at) BETWEEN ? AND ?;
```

```sql
SELECT date(created_at) AS day,
       COALESCE(SUM(CASE WHEN status IN ('validated', 'delivered') THEN total ELSE 0 END), 0) AS revenue,
       COUNT(*) AS orders_count
FROM orders
WHERE date(created_at) BETWEEN ? AND ?
GROUP BY date(created_at)
ORDER BY day ASC;
```

```sql
SELECT COUNT(*) FROM orders WHERE status IN ('draft', 'validated');
```

**Source du graphique + sources** : requêtes vérifiées dans `OrderModel::summary`, `OrderModel::dailyRevenue`, `OrderModel::pending`, `OrderModel::customerStats`, tests croisés SQL ↔ HTML. Type de graphique + méthode : data-to-viz https://www.data-to-viz.com ; Graphique accessible W3C WAI Images https://www.w3.org/WAI/tutorials/images/ ; NN/g Dashboards https://www.nngroup.com/articles/dashboards-preattentive/ ; WCAG Status Messages https://www.w3.org/WAI/WCAG21/Understanding/status-messages.html.

## Profil et paramètres

**Réalisé.** Modification du nom et de l'e-mail ; **changement de mot de passe avec saisie de l'ancien** + nouveau + confirmation ; le mot de passe actuel est revérifié pour changer l'e-mail ; le nouveau diffère de l'ancien, ≥8, confirmation identique ; **aucun champ « rôle » accepté dans une requête de profil** ; rôle seul modifiable par admin dans `/admin/users`, pas depuis `/admin/profile` ; propriété `user_id` / `id` du client n'est pas acceptée depuis profil ; profil toujours pour `current_user`, pas pour id arbitraire. **Pas de préférences langue / notifications** (non prévues au niveau 2).
**Quelles modifications demandent une vérification supplémentaire ?** Changement d'e-mail → mot de passe actuel ; changement de mot de passe → ancien + confirmation + renforcer la session (`session_regenerate_id`, re-login si implémenté) ; rôle → admin + pas depuis profil ; suppression définitive → admin + confirmation + données liées + re-saisie éventuelle. Session `_token` CSRF à chaque formulaire.
Sources : OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html ; NN/g https://www.nngroup.com/articles/persona/

**Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil.** Envoi POST `/admin/profile` avec `role=administrateur`, `is_admin=1`, `user_id`, `id`, `deleted_at`, `password` supplémentaires sur compte `serveur` / test admin non-admin ; rôle relu en base **inchangé** ; POST `/admin/profile/password` ne lit que `old_password`, `new_password`, `new_password_confirm`, `_token`, `username` (ce dernier hidden pour l'accessibilité navigateur, non utilisé par le serveur) ; POST `/admin/users/@id/role` exige `require_admin`. **Résultat : aucune élévation de privilège.** Flash succès + erreurs sans détail technique. Changement de mot de passe puis restauration `password`, ou réinstallation `php bin/install.php --force`, pour les tests de démonstration.

## Retour utilisateur

**Messages de succès / erreur après chaque action** : flash `success`, `error`, `info`, `.flash`, `.flash--*`, fermeture manuelle, `role="status"` / `role="alert"`, icône + texte, pas seulement couleur. Erreurs champ + formulaire + CSRF + conflit + permission + 404 + 403 + 500 sans détail technique. **Chargement** : `data-loading`, bouton `disabled`, `aria-busy`, libellé alternatif, pas de chargement sans fin ; **état vide** + consigne + action ; **confirmation** pour suppression / annulation / action dangereuse (`.confirm-card`, POST CSRF, `danger`, retour). **Fil d'ariane + retour** + `data-back` + liens. **Rafraîchissement + retour arrière** sans perte ; paramètres URL ; Post/Redirect/Get.
**Screens noyaux testés** : connexion, inscription, dashboard (jour/7j/30j/mois, vide/success), clients liste/recherche/tri/pagination/detail/créer/modifier/erreur/suppression/corbeille/restauration/purge, catégories liste/créer/modifier/erreur/doublon/suppression/restauration/purge, produits liste/recherche/tri/filtre/pagination/detail/créer/modifier/erreur/suppression/corbeille/restauration/purge, commandes liste/recherche/tri/filtres/pagination/detail/formulaire multi-lignes/live total/erreur/édition brouillon/validation/livraison/annulation, profil infos/password, comptes liste/créer/rôle, 403, 404, 500, mobile 375 / tablette 768 / desktop 1024 / 1440. **Sources** : WCAG Status Messages https://www.w3.org/WAI/WCAG21/Understanding/status-messages.html ; WCAG Error Identification https://www.w3.org/WAI/WCAG21/Understanding/error-identification.html ; NN/g Error Messages https://www.nngroup.com/articles/error-message-guidelines/ ; NN/g Visibility of System Status https://www.nngroup.com/articles/visibility-system-status/ ; Material Empty States https://material.io/design/communication/empty-states.html.

## Design

### Persona, parcours, information, identité, mise en forme, accessibilité, composants, états, prototypage

Voir `docs/CHARTE_GRAPHIQUE.md`. Résumé : persona Aina serveuse/gestionnaire ; parcours « prendre une commande » ; navigation simple + menu par rôle ; structure liste + détail + formulaire + corbeille + tableau de bord + profil ; identité Gargotte + logo « G » terracotta ; tri par cartes étudié pour grouper la carte mais **non reproduit** ; tri par colonnes serveur retenu. Palette terracotta/crème + noir chaud + accents sémantiques, pas violet-bleu ; Manrope embarquée ; grille 4 px, espacements multiples de 4, `.container`, `.kpi-grid`, `.field-grid`, `.filter-panel`, `.line-row`, `.order-summary`, `.table-wrap`, `.panel`, `.badge`, `.btn`, `.custom-select`, `.empty-state`, `.flash`, `.breadcrumb`, `.mobile-nav` ; rayons 8/12/18/24 ; ombres discrètes ; mouvement ≤300 ms + `prefers-reduced-motion`.
**Contraste mesuré** (algorithme WCAG relative luminance, rendu navigateur, 08/12/2026) : texte principal 14,39 ; texte surface 16,07 ; texte doux 5,30/5,92 ; texte atténué 4,68/5,22 ; blanc/CTA 5,48 ; blanc/CTA foncé 7,68 ; badges 5,12–6,63 ; sidebar 14,40/7,08 ; **aucune violation détectée** seuils 4,5:1 (3:1 grand texte) ; cibles minimum 24 px vérifiées, actions principales 44 px, champs 44 px ; rendu 375 / 768 / 1024 / 1440, `scrollWidth` ≤ `innerWidth`, overflow corrigé `.period-switch`.
**Test auprès d'une personne extérieure au binôme** : **non réalisé** (aucun test utilisateur externe n'a eu lieu ; tests techniques + rendu internes seulement ; ne pas inventer de retours).
Sources : NN/g Persona https://www.nngroup.com/articles/persona/ ; Journey Mapping https://www.nngroup.com/articles/journey-mapping-101/ ; Information Architecture https://www.nngroup.com/topic/information-architecture/ ; Card Sorting https://www.nngroup.com/articles/card-sorting-definition/ ; Style Guide https://www.gov.uk/guidance/style-guide ; Design Systems 101 https://www.nngroup.com/articles/design-systems-101/ ; Material Typography https://material.io/design/typography/the-type-system.html ; Material Spacing https://material.io/design/layout/spacing-methods.html ; Material Grid https://material.io/design/layout/responsive-layout-grid.html ; WCAG Contrast https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html ; WCAG Target Size https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html ; WCAG Target Size Enhanced https://www.w3.org/WAI/WCAG21/Understanding/target-size.html ; WCAG 2.1 https://www.w3.org/TR/WCAG21/.

### Maquettes

Maquettes initiales + rendus validés dans `docs/maquettes/`. Rendus : `login-desktop`, `login-mobile`, `dashboard-desktop`, `dashboard-mobile`, `orders-list-desktop`, `order-form-desktop`, `order-form-mobile`, `customers-list-desktop`, `products-list-desktop`, `profile-desktop`, `users-desktop`, `categories-desktop`. Charte `docs/CHARTE_GRAPHIQUE.md`. La maquette `order-form-*` présente le sélecteur client, produits dynamiques, quantités, `unit_price`, sous-totaux, total, bouton `Enregistrer le brouillon`, statuts séparés. Outils de maquette recommandés : Figma / FigJam, Excalidraw pour croquis, Playwright pour rendus réels ; tests utilisateurs peu nombreux (5 participants, une session chacun, consigne identique, enregistrement du parcours « prendre une commande », notes, tri des problèmes par sévérité, corrections, retest).
Sources : Figma https://www.figma.com ; Excalidraw https://excalidraw.com ; NN/g Card Sorting https://www.nngroup.com/articles/card-sorting-definition/ ; Storytelling with Data https://www.storytellingwithdata.com/blog ; W3C WAI Form Validation https://www.w3.org/WAI/tutorials/forms/validation/.
