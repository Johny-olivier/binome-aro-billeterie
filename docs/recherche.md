# Note de recherche — Gargotte

Réponses courtes (3 à 5 lignes par piste), avec les sources consultées. Les choix techniques sont expliqués. Les mesures et tests cités viennent de tests réels faits sur ce dépôt le **08/12/2026**. Rien n'est inventé. Ce qui n'a pas été fait est indiqué comme non réalisé.

Contexte choisi : **gargote**. Application FlightPHP 3 + SQLite + PHP 8.3 + HTML/CSS/JS natif. Police Manrope. Pas de service externe, pas de Bootstrap. Rendu serveur avec échappement `e()`, requêtes préparées.

## Authentification

### Inscription, connexion, déconnexion, réinitialisation du mot de passe

**Réalisé.** Inscription publique avec rôle `utilisateur`, connexion par e-mail + mot de passe, déconnexion POST avec CSRF. Les comptes de démonstration sont fournis. Le mot de passe est haché avec `password_hash(PASSWORD_BCRYPT)` et vérifié avec `password_verify`. On limite à 5 tentatives / 10 minutes par session. Les messages d'erreur sont génériques. La session est régénérée à la connexion et à la déconnexion. Timeouts : 30 min inactivité, 8 h maximum.

**Réinitialisation du mot de passe : réalisée au niveau 3.** Le lien est simulé dans `storage/logs/emails.log`. Le jeton est aléatoire, stocké haché, valable 30 minutes, à usage unique. Le message reste le même si l’adresse n’existe pas. Limite : 3 demandes par heure et par compte.

Source : OWASP Password Storage Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html ; OWASP Forgot Password Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html

### Comment stocker un mot de passe en sécurité ?

Ne jamais stocker le mot de passe en clair ni le mettre dans les logs. Utiliser une fonction dédiée au hachage, ici `password_hash` avec bcrypt. Le sel est géré par la bibliothèque. On vérifie avec `password_verify`. Pas de troncature artificielle du mot de passe. Limiter les tentatives. Utiliser HTTPS. Demander le mot de passe actuel avant un changement sensible. Éviter de révéler si une adresse e-mail existe.

Source : OWASP Password Storage Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html ; OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html ; PHP `password_hash` https://www.php.net/manual/en/function.password-hash.php

### Session ou jeton : quelle différence ?

**Session serveur choisie.** Le cookie contient seulement un identifiant de session opaque et aléatoire. Les données restent côté serveur. Le cookie est `httponly`, `samesite=Lax`, `secure` sur HTTPS, en mode `strict_mode`, `use_only_cookies`. La session est régénérée et expire. La session est vidée à la déconnexion.

Un jeton signé, par exemple JWT, transporte des informations. Il convient souvent aux API sans état. Il faut prévoir expiration, révocation ou stockage serveur, protection du secret, vérification de signature / `aud` / `iss`. CSRF reste nécessaire avec les cookies.

Source : OWASP Session Management Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Session_Management_Cheat_Sheet.html ; OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html

## Autorisation

### Authentification et autorisation : quelle différence ? Où vérifier les droits ?

Authentification = qui est la personne. Autorisation = ce que la personne a le droit de faire. Le contrôle ne repose jamais seulement sur l'interface : masquer un bouton ne protège rien.

Côté serveur, on vérifie le rôle, la propriété, l'état et le jeton CSRF. Fonctions utilisées : `require_login`, `require_manager`, `require_admin`, `require_order_access`, `is_manager`, `is_admin`. Toutes les routes et actions sont protégées, y compris l'accès par identifiant.

Utilisateur : commandes propres, clients, profil. Gestionnaire : tableau de bord, commandes, clients, produits, catégories, corbeille, changements de statut. Administrateur : comptes et suppression définitive. Visiteur : connexion / inscription. CSRF vérifié sur chaque POST.

Source : OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html ; OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html ; FlightPHP Security https://docs.flightphp.com/learn/security

### Droits par rôle

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Voir la page de connexion | Oui | Oui | Oui | Oui |
| Se connecter / s'inscrire | Oui | Oui | Oui | Oui |
| Espace connecté + profil | Non | Oui | Oui | Oui |
| Changer son nom, e-mail (mot de passe actuel si e-mail), mot de passe | Non | Oui | Oui | Oui |
| Voir les produits (carte) | Non | Oui | Oui | Oui |
| Voir la carte pour composer une commande | Non | Oui | Oui | Oui |
| Créer / modifier les produits et catégories | Non | Non | Oui | Oui |
| Voir / créer un client ; modifier un client | Non | Oui | Oui | Oui |
| Supprimer / restaurer un client ; purge définitive si aucune commande | Non | Non | Supprimer/restaurer | Oui |
| Voir les commandes | Non | Ses commandes | Toutes | Toutes |
| Créer une commande ; modifier son brouillon | Non | Ses commandes | Accès gestionnaire | Oui |
| Un utilisateur modifie-t-il une commande d'un autre ? | Non | Non | Autorisé (gestionnaire) | Autorisé |
| Changer statut : validation/livraison ; annuler | Non | Non | Oui | Oui |
| Tableau de bord + période + graphique | Non | Non | Oui | Oui |
| Gérer les comptes ; modifier les rôles | Non | Non | Non | Oui |
| Modifier son propre rôle depuis son profil | Non | Non | Non | Non |

**Test réalisé.** Compte `serveur@gargotte.fr`. Actions interdites sur tableau de bord, création produit, catégories, comptes, suppression client, commande d'un autre, changement statut, accès par identifiant, injection `role`. Résultat : accès refusé clair `/403`, aucune élévation, aucune mutation. Gestionnaire + administrateur autorisés.

## Navigation

### Menu, une adresse par écran, page introuvable, fil d’Ariane, retour, refresh

Menu adapté au rôle. Navigation mobile séparée. Adresses : `/`, `/login`, `/register`, `/logout`, `/403`, `/404`, `/admin/dashboard`, `/admin/customers[…]`, `/admin/categories[…]`, `/admin/products[…]`, `/admin/orders[…]`, `/admin/profile[…]`, `/admin/users[…]`.

Une adresse par écran. Adresse inconnue → 404 humaine. Adresse `/500` → erreur serveur sans détail. `notFound` renvoie une page claire. Fil d’Ariane rendu par `breadcrumbs()`. Post/Redirect/Get après chaque action réussie. Retour arrière + rafraîchissement sans renvoi accidentel. Paramètres de liste conservés dans l'adresse.

Source : FlightPHP Routing https://docs.flightphp.com/learn/routing ; FlightPHP Middleware https://docs.flightphp.com/learn/middleware ; NN/g Breadcrumbs https://www.nngroup.com/articles/breadcrumbs/ ; Post/Redirect/Get https://en.wikipedia.org/wiki/Post/Redirect/Get

### Que désigne une route ? Comment traiter une adresse inexistante ?

Route = méthode HTTP + schéma d'adresse + gestionnaire. `$router->get/post(...)`, `@id:[0-9]+`, groupes `/admin`, middleware. Adresse inconnue, identifiant inexistant ou supprimé → 404. Mauvais rôle → 403. Erreur serveur → 500 générique + journal serveur `storage/logs`.

Source : FlightPHP Routing https://docs.flightphp.com/learn/routing ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

## Liste

### Tri, recherche, filtres, pagination, message vide

**Tri + filtre + recherche + pagination côté serveur.** `ORDER BY` avec colonne en liste blanche et direction `ASC` / `DESC`. `WHERE`. Recherche `LIKE` échappée : `ESCAPE '\'`, `%` / `_` neutralisés. `COUNT`. `LIMIT` + `OFFSET`. Le tri s'applique à l'ensemble des données filtrées, pas seulement à la page.

Paramètres dans l'adresse : `sort`, `direction`, `page`, `search`, `statut`, `client`, `du`, `au`, `categorie`, `corbeille`. Selon la liste, aussi `tri`, `ordre`, `par_page`, `corbeille`. Recherche avec délai : JS `data-search-debounce`, 550 ms, `requestSubmit`, repli sans JS. Filtres renvoyés. Page invalide ramenée dans les bornes.

**État vide.** Message clair + consigne + action. Si aucun résultat ne correspond, proposer de réinitialiser ou effacer la recherche. Pas de liste vide sans explication.

Source : SQLite SELECT https://www.sqlite.org/lang_select.html ; SQLite expression `LIKE` https://www.sqlite.org/lang_expr.html#like ; SQLite indexes https://www.sqlite.org/lang_createindex.html ; MDN `debounce` https://developer.mozilla.org/en-US/docs/Glossary/Debounce ; NN/g Card Sorting https://www.nngroup.com/articles/card-sorting-definition/ ; Material Empty States https://material.io/design/communication/empty-states.html

### Pagination côté client ou serveur ? Comment trier et filtrer sans tout charger ?

**Pagination côté serveur.** La base ne renvoie que la page demandée. Le total vient d'un `COUNT` filtré. `paginate()` calcule `total`, `pages`, `page`, `offset`, `per_page`, `from`, `to`. `pagination_links()` affiche numéros, premier/précédent/suivant/dernier, ellipses. Les liens gardent les filtres.

Côté client, trier/filtrer des données déjà chargées ne sert que pour de très petites tables. Cela masque les données absentes. Chargement borné. Index SQLite sur colonnes de tri, recherche et filtres : `idx_customers_name`, `idx_customers_email`, `idx_orders_created`, `idx_orders_status`, `idx_orders_customer`, `idx_orders_user`, `idx_products_name`, `idx_products_category`, `deleted_at`, `idx_order_lines_product`.

**Test avec grand nombre de lignes.** 1 000 clients ajoutés (1 010 au total). Mesures locales indicatives PHP + SQLite, cache chaud, 08/12/2026. `GET` ~15 ms ; recherche ~6 ms ; page ~4 ms ; tri ~8 ms ; recherche + tri + page + filtre ~5 ms. Recherche + tri vérifiés sur ensemble filtré, pas seulement page. Tri lexicographique SQLite vérifié. Base remise au jeu de démonstration.

Source : SQLite SELECT https://www.sqlite.org/lang_select.html

## Détail

### Données liées, historique, actions, retour, N+1, identifiant inexistant

**Client.** Coordonnées + stats + historique + actions. `forCustomer`, limite 8, restreint aux commandes propres pour utilisateur. **Produit.** Catégorie, prix, stock, description, commandes récentes `recentForProduct`, limite 6, restreintes. **Commande.** Client, lignes, `product_id`, `quantity`, `unit_price`, sous-totaux, total, statut, créateur, horodatages, transitions, annulation, brouillon. **Catégorie.** Produits comptés, blocage si produits rattachés.

Retour vers la liste + fil d’Ariane. Lien partageable.

**Problème N+1.** Charger N objets puis faire une requête par objet pour chaque relation coûte N+1. On préfère les jointures, requêtes groupées, préchargement explicites. Pas de hydratation paresseuse implicite. Le rendu ne charge que les données affichées.

**Identifiant inexistant.** `getById` renvoie `null`, contrôleur renvoie 404. En corbeille : accès selon droits ; message 404 si absent. Commande annulée reste consultable mais ne peut plus évoluer. **Données sensibles.** Mot de passe, `current_password`, jetons CSRF jamais réaffichés. Sorties échappées. Erreurs sans détail technique.

Source : Laravel Eager Loading / problème « N + 1 » https://laravel.com/docs/eloquent-relationships#eager-loading ; Martin Fowler Lazy Load https://martinfowler.com/eaaCatalog/lazyLoad.html ; SQLite Foreign Keys https://www.sqlite.org/foreignkeys.html ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

## Formulaire

### Validation serveur, erreurs près du champ, saisie conservée, anti double envoi

Champs typés. Validation native HTML5. Validation serveur refaite. Côté serveur au moins aussi strict que côté client. Entrées trimées, tailles limitées, nombres contrôlés, listes blanches, e-mail `filter_var`. Contrôles base `CHECK`, `UNIQUE`, `NOT NULL`, FK. Transactions. Recalcul serveur des prix et totaux. `unit_price` recopié.

Erreurs `$errors['champ']`, `field_class`, `field_error`, `field_describedby`, `aria-invalid`, `aria-describedby`. Messages clairs en français. Champ concerné marqué. Valeurs `$values` / `old_value` renvoyées. Saisie conservée. Code HTTP 422. `_token` CSRF `hash_equals`.

Anti double envoi : JS `form[data-loading]` désactive le bouton + `data-loading-label`, `aria-busy`. Post/Redirect/Get après succès. Annuler + enregistrer. Valeurs par défaut.

Source : OWASP Input Validation Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html ; MDN Form Validation https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation ; WCAG Error Identification https://www.w3.org/WAI/WCAG21/Understanding/error-identification.html ; WCAG Labels or Instructions https://www.w3.org/WAI/WCAG21/Understanding/labels-or-instructions.html ; Post/Redirect/Get https://en.wikipedia.org/wiki/Post/Redirect/Get ; NN/g Error Messages https://www.nngroup.com/articles/error-message-guidelines/

### Où valider les données ? Qui valide en dernier : le client ou le serveur ?

Le client peut aider tôt. **Le serveur est l'autorité finale.** On ne fait pas confiance aux données reçues. On revérifie droits, CSRF, état actuel en base, transitions, conflits, propriété, identifiant. Exemples : e-mail unique, catégorie portant déjà le nom, produit encore disponible, commande toujours en brouillon. Messages serveur sans fuite technique.

Source : OWASP Input Validation Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Input_Validation_Cheat_Sheet.html ; MDN Form Validation https://developer.mozilla.org/en-US/docs/Learn/Forms/Form_validation

**Règles par formulaire.** Tous les formulaires ont erreurs proches du champ, saisie conservée, validation serveur, anti double envoi, CSRF.

| Formulaire | Règles de validation | Message d'erreur affiché (exemples) |
|---|---|---|
| Connexion | e-mail valide, mot de passe requis, `password_verify`, 5 tentatives / 10 min, `_token`, session régénérée | Adresse e-mail ou mot de passe incorrect ; champ + global ; trop de tentatives |
| Inscription | nom 2–80, e-mail valide + unique + ≤190, mot de passe ≥8 + confirmation, rôle forcé `utilisateur`, `_token` | messages FR champ + global, saisie conservée, PRG |
| Client | nom 2–100 ; téléphone vide ou 6–30 `[0-9 +().-]` ; e-mail vide ou valide + ≤190 ; CSRF ; connecté ; 422 | erreurs proches + `aria-invalid`, nom/e-mail/téléphone, saisie conservée |
| Catégorie | nom 2–60, pas de doublon `COLLATE NOCASE`, `_token`, gestionnaire ; suppression bloquée si liens ; id valide + état actuel | Une catégorie porte déjà ce nom ; longueur ; impossible supprimer ; catégorie introuvable |
| Produit | nom 2–120 ; catégorie id + active ; description ≤500 ; prix numérique 0..99 999 + 2 décimales + virgule ; stock entier 0..99 999 ; `CHECK(price >=0)`, `CHECK(stock >=0)`, FK ; `_token` ; gestionnaire | choisir catégorie ; prix ; stock ; description ; nom ; catégorie disparue ; produit introuvable |
| Commande | `customer_id` id + actif ; 1–30 lignes ; produit id + actif + non supprimé ; quantité `1..99` ; ligne vide permise seulement si totalement vide ; même produit cumulé ≤99 ; total + prix serveur ; brouillon ; `UNIQUE(order_id,product_id)` ; `_token` ; accès propriétaire/gestionnaire | choisir client ; ajouter ligne ; choisir produit ; quantité ; produit indisponible ; max lignes ; total produit ; client disparu ; saisie conservée |
| Changer statut commande | `draft→validated`, `validated→delivered`, `OrderModel::canTransition`, statut liste blanche, `_token`, gestionnaire, id + état actuel | Ce changement de statut n'est pas autorisé |
| Annuler commande | `draft` ou `validated` → `cancelled`, `_token`, gestionnaire, confirmation client + total, id + état actuel, pas restauration | Cette commande ne peut plus être annulée |
| Profil infos | nom 2–80 ; e-mail valide + unique hors soi ; e-mail différent exige `current_password` + `password_verify` ; `_token` ; `current_user` ; aucun `role`, `id`, `user_id`, `password`, `deleted_at`, `is_admin` | erreurs proches ; aucune élévation ; informations conservées |
| Profil mot de passe | `old_password` + `password_verify` ; `new_password` ≥8 + différent ancien + `new_password_confirm` ; `_token` ; `session_regenerate_id(true)` | ancien incorrect ; nouveau court ; nouveau identique ; confirmation différente |
| Création compte admin | nom 2–80 ; e-mail valide + unique ; mot de passe ≥8 ; rôle `utilisateur|gestionnaire|administrateur` ; `_token` ; admin | rôle ; e-mail ; mot de passe ; nom ; saisie conservée |
| Changement rôle compte admin | id existant ; rôle liste blanche ; `_token` ; admin ; pas modifier son propre rôle | Ce rôle n’est pas valide ; compte introuvable ; vous ne pouvez pas modifier votre propre rôle |
| Suppression + restauration + purge | confirmation + `_token` + droits ; `deleted_at` ; `restore` ; purge admin ; purge bloquée si données liées ; produit commandes intactes ; client commandes bloquantes ; catégorie produits bloquants | confirmation claire ; données liées ; introuvable ; accès refusé |

## Suppression logique et suppression définitive

**Suppression logique.** `customers`, `categories`, `products` ont `deleted_at`. Suppression normale remplit `deleted_at`, ne supprime pas la ligne. Listes, recherches, tris, filtres, `allActive` ignorent les lignes supprimées. Produits supprimés retirés de la vente mais commandes passées intactes. `order_lines` conservées, `unit_price` figé, produit encore référencé. Clients supprimés gardent commandes. Catégorie supprimée seulement si aucun produit n'y reste, y compris corbeille. **Corbeille** + restauration gestionnaire. `products?corbeille=1`, `customers?corbeille=1`, `categories?corbeille=1`. Confirmation obligatoire. POST + CSRF + droits serveur.

**Suppression définitive.** Réservée à l'administrateur. Irréversible. `forceDelete`. Pas de cascade ni orphelins.

Choix retenu pour les données liées : **blocage**.

- Client purge bloquée si `orders` référence le client.
- Produit purge bloquée si `order_lines` référence le produit : `ON DELETE RESTRICT`, `hasOrderLines`.
- Catégorie suppression + purge bloquées si `products` référence la catégorie : `ON DELETE RESTRICT`, `hasProducts`.
- Contrôles applicatifs renvoient un message clair avant la FK.
- `order_lines.order_id ON DELETE CASCADE` réservé à la suppression d'une commande, non exposé.
- `order_lines` pas soft-deleted.
- Commandes non supprimées ; annulation si permise.
- Admin purge seulement si données liées absentes.

Suppression logique préserve historique, données liées, `unit_price`. `PRAGMA foreign_key_check`, `PRAGMA integrity_check`.

Source : SQLite Foreign Key Support https://www.sqlite.org/foreignkeys.html ; SQLite PRAGMA `foreign_key_check`, `integrity_check` https://www.sqlite.org/pragma.html ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

## Tableau de bord

**Indicateurs retenus.** Quatre principaux + détail du jour. Chiffre d'affaires sur commandes `validated` + `delivered`, hors `draft` / `cancelled`. Commandes totales + livrées. Panier moyen = revenue / paid_orders. En attente = `draft` + `validated`. Commandes du jour + revenue + livrées. Commandes à traiter + `pending()`. Raccourcis. Pas trop d'indicateurs.

Montants `money()`, `€`, `tabular-nums`, date + période source. **Période choisie** : `jour`, `7j`, `30j`, `mois`, défaut `7j`, valeur invalide → `7j`. `jour` = aujourd'hui. `7j` = 6 jours en arrière + aujourd'hui. `30j` = 29 jours + aujourd'hui. `mois` = 1er du mois. `to` = aujourd'hui.

**Totaux identiques.** `OrderModel::summary`, `OrderModel::sum`, `OrderModel::dailyRevenue`, `OrderModel::customerStats`, SQL `SUM/COUNT`, vérification HTML ↔ liste ↔ SQL. Ex. `128,00 €` tableau de bord + `128,00 €` liste + `153,50 €` montant total. Champs `orders_count`, `delivered_count`, `revenue`, `total`, `paid_orders`, `average_ticket`.

**Graphique.** Barres verticales, une barre par jour, chiffre d'affaires. Pas camembert. Pas ligne lissée inventée. Axe x `jj/mm`. Valeur affichée. Zéro explicite `—`. Barre minimale pour valeur >0. Barre minimale affichée. `role="list"`, `aria-label`. Chaque point a valeur + date + libellé. Alternative `table.sr-only`. État vide `empty-state` si `maxRevenue == 0`. Pas de barre inventée. Comparaison quantitative entre jours, évolution de magnitude. Source type graphique + accessibilité ci-dessous.

**Requête SQL principale.**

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

Source : data-to-viz https://www.data-to-viz.com ; Graphique accessible W3C WAI Images https://www.w3.org/WAI/tutorials/images/ ; NN/g Dashboards https://www.nngroup.com/articles/dashboards-preattentive/ ; WCAG Status Messages https://www.w3.org/WAI/WCAG21/Understanding/status-messages.html

## Profil et paramètres

**Réalisé.** Modification du nom et de l'e-mail. Changement de mot de passe avec ancien + nouveau + confirmation. L'ancien mot de passe est revérifié pour changer l'e-mail. Le nouveau diffère de l'ancien, fait au moins 8 caractères, confirmation identique. Changement mot de passe exige ancien + confirmation + `session_regenerate_id(true)`.

**Aucun champ « rôle » accepté dans une requête de profil.** Seul un administrateur peut modifier un rôle dans `/admin/users`. Le profil ne modifie que `name`, `email`, `current_password`, `old_password`, `new_password`, `new_password_confirm`, `_token`. Le hidden `username` sert seulement la compatibilité navigateur. `user_id` vient `current_user`, jamais POST. Le rôle ne peut pas être injecté. Pas de préférences langue / notifications au niveau 2.

**Quelles modifications demandent une vérification supplémentaire ?** Changer e-mail → mot de passe actuel. Changer mot de passe → ancien + confirmation + régénérer la session. Rôle → admin. Suppression définitive → admin + confirmation + données liées + re-saisie éventuelle. `_token` CSRF sur chaque formulaire.

**Test réalisé.** POST `/admin/profile` avec `role`, `is_admin`, `id`, `user_id`, `password`, `deleted_at`, `role=administrateur`, `is_admin=1`. Rôle relu SQLite inchangé. Test séparé + profil résultat global vert.

Source : OWASP Authentication Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html ; OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html ; NN/g Persona https://www.nngroup.com/articles/persona/

## Retour utilisateur

Messages de succès + erreur après chaque action. `.flash`, `.flash--success`, `.flash--error`, `.flash--info`, fermeture manuelle, `role="status"` / `role="alert"`, icône + texte. Pas seulement couleur. Erreurs champ + formulaire + CSRF + conflit + permission + 404 + 403 + 500 sans détail technique.

**Chargement.** `data-loading`, bouton `disabled`, `aria-busy`, libellé alternatif, `data-loading-label`. Pas de chargement sans fin. **État vide.** Consigne + action. **Confirmation.** Suppression / annulation / action dangereuse. `.confirm-card`, POST CSRF, `danger`, retour. Fil d’Ariane + retour + `data-back`. Rafraîchissement + retour arrière sans perte. Paramètres URL. Post/Redirect/Get.

**Screens testés.** Connexion / inscription / logout. Dashboard + périodes + état vide. Listes + filtres + tri + recherche + pagination + corbeille + restauration + purge. Détails + ids. Formulaires + erreurs + corrections. Commande brouillon + statuts + annulation + confirmations. Profil + password. Comptes. 403 / 404 / 500. Mobile + desktop. `render_error_page`, `notFound`, flash, `.field-error`, `.empty-state`, `.breadcrumb`, `.order-steps`. `422` renvoie saisie. PRG + `_token`.

Source : WCAG Status Messages https://www.w3.org/WAI/WCAG21/Understanding/status-messages.html ; WCAG Error Identification https://www.w3.org/WAI/WCAG21/Understanding/error-identification.html ; NN/g Error Messages https://www.nngroup.com/articles/error-message-guidelines/ ; NN/g Visibility of System Status https://www.nngroup.com/articles/visibility-system-status/ ; Material Empty States https://material.io/design/communication/empty-states.html

## Design

Voir `docs/charte-graphique.md`.

Résumé. Persona Aina serveuse/gestionnaire. Parcours « prendre une commande ». Navigation simple + menu par rôle. Structure liste + détail + formulaire + corbeille + tableau de bord + profil. Identité Gargotte + logo « G » terracotta. Tri par colonnes serveur retenu. Tri par cartes pensé pour grouper la carte mais non reproduit. Palette terracotta/crème + noir chaud + accents sémantiques. Pas violet-bleu. Manrope. Espacement 4 px. Grille. Rayons 8/12/18/24. Ombres discrètes. Mouvement ≤300 ms + `prefers-reduced-motion`. Composants `.container`, `.kpi-grid`, `.field-grid`, `.filter-panel`, `.line-row`, `.order-summary`, `.table-wrap`, `.panel`, `.badge`, `.btn`, `.custom-select`, `.empty-state`, `.flash`, `.breadcrumb`, `.mobile-nav`.

**Contraste mesuré.** Rendu navigateur + algorithme WCAG. 08/12/2026. Texte principal 14,39 ; surface 16,07 ; texte doux 5,30/5,92 ; texte atténué 4,68/5,22 ; blanc/CTA 5,48 ; blanc/CTA foncé 7,68 ; badges 5,12–6,63 ; sidebar 14,40/7,08. Seuils 4,5:1 + 3:1 grand texte. Aucune violation détectée. Cibles minimum 24 px, actions principales 44 px, champs 44 px. Rendu 375 / 768 / 1024 / 1440. `scrollWidth <= innerWidth`. Overflow `.period-switch` corrigé.

**Test externe.** Parcours « prendre une commande » auprès d'une personne extérieure au binôme : **non réalisé.** Pas de retour inventé. Tests internes seulement.

Source : NN/g Persona https://www.nngroup.com/articles/persona/ ; Journey Mapping https://www.nngroup.com/articles/journey-mapping-101/ ; Information Architecture https://www.nngroup.com/topic/information-architecture/ ; Card Sorting https://www.nngroup.com/articles/card-sorting-definition/ ; Style Guide https://www.gov.uk/guidance/style-guide ; Design Systems 101 https://www.nngroup.com/articles/design-systems-101/ ; Material Typography https://material.io/design/typography/the-type-system.html ; Material Spacing https://material.io/design/layout/spacing-methods.html ; Material Grid https://material.io/design/layout/responsive-layout-grid.html ; WCAG Contrast https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html ; WCAG Target Size https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html ; WCAG Target Size Enhanced https://www.w3.org/WAI/WCAG21/Understanding/target-size.html ; WCAG 2.1 https://www.w3.org/TR/WCAG21/

### Maquettes

Maquettes initiales + rendus validés dans `docs/maquettes/`. Rendus : `login-desktop`, `login-mobile`, `dashboard-desktop`, `dashboard-mobile`, `orders-list-desktop`, `order-form-desktop`, `order-form-mobile`, `customers-list-desktop`, `products-list-desktop`, `profile-desktop`, `users-desktop`, `categories-desktop`. Charte `docs/charte-graphique.md`.

`order-form-*` présente sélecteur client, produits dynamiques, quantités, `unit_price`, sous-totaux, total, bouton `Enregistrer le brouillon`, statuts. Outils recommandés : Figma / FigJam, Excalidraw, Playwright. Tests utilisateurs peu nombreux : 5 participants, une session chacun, consigne identique, parcours « prendre une commande », notes, tri par sévérité, corrections, retest. Ces recommandations ne valent pas test externe réalisé.

Source : Figma https://www.figma.com ; Excalidraw https://excalidraw.com ; NN/g Card Sorting https://www.nngroup.com/articles/card-sorting-definition/ ; Storytelling with Data https://www.storytellingwithdata.com/blog ; W3C WAI Form Validation https://www.w3.org/WAI/tutorials/forms/validation/


## Niveau 3

### Mot de passe oublié et vérification d’e-mail

Le jeton est créé côté serveur avec `random_bytes`, puis seul son hash SHA-256 est stocké. On peut donc vérifier le lien sans garder le jeton en clair dans la base. Après usage, on marque le jeton comme utilisé et on invalide les autres jetons du compte. Le message de demande est le même pour une adresse connue ou inconnue, pour ne pas révéler si le compte existe.

Pour la vérification d’e-mail, le compte est créé avec `email_verified_at` vide. Tant que l’adresse n’est pas vérifiée, la personne peut se connecter, ouvrir son profil et demander un nouveau lien, mais les autres pages sont bloquées. Si elle change d’adresse dans le profil, la nouvelle adresse est mise en attente dans `pending_email` : l’ancienne adresse reste active jusqu’à la vérification de la nouvelle.

Sources : OWASP Forgot Password Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Forgot_Password_Cheat_Sheet.html ; OWASP Password Storage Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Password_Storage_Cheat_Sheet.html

### Journal et historique

Le journal garde les connexions réussies ou refusées, les suppressions, les purges, les changements de rôle et les changements de statut. On n’y écrit jamais de mot de passe ni de jeton. L’écran `/admin/journal` est réservé à l’administrateur et peut être filtré par action, utilisateur et dates.

L’historique des commandes est séparé : commande, ancien statut, nouveau statut, utilisateur et date. Il est rempli quand la commande est créée et à chaque changement autorisé. Les transitions restent `draft` vers `validated`, puis `validated` vers `delivered`. L’annulation reste possible seulement depuis `draft` ou `validated`, par un gestionnaire ou un administrateur.

Source : OWASP Authorization Cheat Sheet https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html

### Corbeille, alertes, préférences et perte de connexion

La corbeille regroupe les clients, catégories et produits supprimés. Restaurer un élément ne restaure pas les autres : restaurer un client ne touche pas ses commandes, qui n’ont jamais été supprimées. Restaurer un produit ne le montre dans la carte que si sa catégorie est active. La purge reste réservée à l’administrateur et elle est bloquée quand des données sont liées. On ne vide pas la corbeille automatiquement, parce que la suppression définitive est irréversible.

Les alertes du tableau de bord sont calculées en SQL : stock de 5 ou moins, commande validée depuis plus de 2 heures. Chaque alerte a un texte, une icône et un lien vers la liste filtrée. Les préférences sont dans la table `user_preferences` : langue `fr` ou `en` pour la navigation principale, et alertes activées ou non. Elles sont lues à la connexion, donc retrouvées depuis un autre navigateur.

Quand le navigateur passe hors ligne, le formulaire n’est pas envoyé : un message explique que la saisie est conservée, et le bouton Réessayer renvoie le même formulaire une fois la connexion revenue. Le garde anti-double-envoi évite un second clic. Si le serveur a déjà traité la demande mais que la réponse est perdue, il peut rester un risque de doublon : nous n’avons pas ajouté de clé d’idempotence côté serveur.

Sources : SQLite SELECT https://www.sqlite.org/lang_select.html ; MDN Window online https://developer.mozilla.org/en-US/docs/Web/API/Window/online_event ; MDN Window offline https://developer.mozilla.org/en-US/docs/Web/API/Window/offline_event ; MDN Navigator onLine https://developer.mozilla.org/en-US/docs/Web/API/Navigator/onLine ; WCAG Contrast https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html

## Points laissés ouverts

- Pas de vrai envoi d’e-mail : les liens sont dans `storage/logs/emails.log`. Suppression logique des commandes : non implémentée, on annule une commande à la place.
- Test externe + relecture humaine sources + vérification membre 2 + push/PR + review enseignant restent à faire.
- Pas de claim compatibilité lecteur d'écran au-delà des checks structurels + WCAG + contraste + cibles + attributs `aria-*`. Pas d'audit expert humain.
- Captures vérifiées structurellement + DOM + screenshots commités ; pas d'inspection image par modèle sans vision.
