# Projet Gargotte – Roadmap et répartition des tâches

Ce document regroupe les fonctionnalités à réaliser pour notre application de gestion de gargotte. Il nous servira de guide pour organiser le travail et suivre l'avancement du projet.

## Stack technique

- **Framework :** FlightPHP (architecture MVC, sans couche Service).
- **Base de données :** SQLite avec PDO.
- **Frontend :** HTML, CSS et JavaScript natif. Un outil comme Chart.js pourra être utilisé pour les graphiques.

---

## 1. Gestion des droits d'accès

Le tableau ci-dessous présente les actions autorisées pour chaque type d'utilisateur. Ces règles seront appliquées dans le `AuthMiddleware` et au niveau des vues.

| Action | Visiteur | Utilisateur (Serveur) | Gestionnaire (Gérant) | Administrateur |
| :--- | :---: | :---: | :---: | :---: |
| Voir la page de connexion | Oui | Oui | Oui | Oui |
| Se connecter / S'inscrire | Oui | Oui | Oui | Oui |
| Voir le tableau de bord | Non | Non | Oui | Oui |
| Créer / Modifier un client | Non | Oui | Oui | Oui |
| Supprimer un client | Non | Non | Oui | Oui |
| Voir les produits (carte) | Non | Oui | Oui | Oui |
| Créer / Modifier un produit | Non | Non | Oui | Oui |
| Créer une commande | Non | Oui | Oui | Oui |
| Changer le statut / Supprimer une commande | Non | Non | Oui | Oui |
| Gérer les comptes utilisateurs | Non | Non | Non | Oui |

---

## 2. Tâches à réaliser ensemble

### A. Design et interface

**Livrables : maquettes et charte graphique**

- [ ] Définir deux personas (par exemple, Jean le serveur et Marie la gérante) et présenter leurs parcours dans l'application.
- [ ] Préparer la charte graphique : choisir deux couleurs principales, une police lisible et créer le logo de la Gargotte.
- [ ] Réaliser les maquettes des principaux écrans : connexion, tableau de bord, liste des clients et formulaire de commande.
- [ ] Vérifier l'accessibilité de l'interface : contraste de 4.5:1 minimum pour le texte et zones tactiles d'au moins 44 × 44 px.
- [ ] Définir les différents états des composants : normal, survol, désactivé et chargement.

### B. Base de données et configuration

- [ ] Créer les tables SQL : `users`, `customers`, `categories`, `products`, `orders` et `order_lines`.
- [ ] Préparer le fichier `seed.sql` avec quelques données de départ : 1 administrateur, 1 gérant, 1 serveur, 5 clients et 10 plats.
- [ ] Configurer `public/index.php` pour la connexion à SQLite avec PDO, ainsi que `routes.php` et le `SecurityHeadersMiddleware`.
- [ ] Créer le fichier `layout.php` pour avoir une structure commune aux pages, avec un menu qui s'adapte au rôle de l'utilisateur.

### C. Documentation et démonstration

- [ ] Rédiger le `README.md` avec les étapes d'installation et les raisons de nos choix techniques.
- [ ] Regrouper les recherches de chaque membre dans un fichier `recherche.md`.
- [ ] Préparer le déroulement de la démonstration : inscription, création d'un client, création d'une commande, utilisation des filtres, tentative d'une action non autorisée, suppression et consultation du tableau de bord.

---

## 3. Partie A (hectorfresh) : Socle, sécurité, clients et tableau de bord

### Authentification (Niveau 1)

- [ ] **`UserModel` :** créer les méthodes `findByEmail`, `create` et `updatePassword`.
- [ ] **`AuthController` :**
  - [ ] Afficher les formulaires de connexion et d'inscription.
  - [ ] Vérifier le mot de passe avec `password_verify()` et ouvrir une session après la connexion.
  - [ ] Déconnecter l'utilisateur en détruisant sa session.
- [ ] **`AuthMiddleware` :** empêcher les utilisateurs non connectés d'accéder aux routes `/admin/*`.

### Gestion des clients (Niveau 1)

- [ ] **`CustomerModel` :** créer les méthodes `getAll` (avec recherche `LIKE` et pagination `LIMIT/OFFSET`), `getById`, `create`, `update` et `delete`.
- [ ] **`CustomerController` :** gérer les différentes actions : `index`, `create`, `store`, `show`, `edit`, `update` et `delete`.
- [ ] **Vues à créer :**
  - `customers/list.php` : afficher les clients avec recherche, pagination et un message si aucun résultat n'est trouvé.
  - `customers/form.php` : formulaire d'ajout et de modification.
  - `customers/detail.php` : afficher les informations du client et son historique de commandes.
- [ ] **Sécurité :** gérer le cas où un client n'existe pas (erreur 404) et demander une confirmation avant sa suppression.

### Tableau de bord (Niveau 2)

- [ ] **`DashboardController` :** récupérer les données nécessaires, notamment le chiffre d'affaires du jour et le nombre de commandes en cours.
- [ ] **Vue `dashboard/index.php` :** afficher les informations principales et un graphique, par exemple les ventes par catégorie.

---

## Note de recherche – Partie A (Socle et sécurité)

### 1. Comment stocker un mot de passe de manière sécurisée ?

Un mot de passe ne doit jamais être enregistré directement dans la base de données. Il faut d'abord le hacher avec une fonction adaptée.

En PHP, on peut utiliser `password_hash()` avec l'algorithme `PASSWORD_BCRYPT`. Cette fonction génère automatiquement un sel aléatoire, ce qui rend les mots de passe plus difficiles à retrouver en cas de fuite de la base de données.

Pour vérifier le mot de passe lors de la connexion, on utilise `password_verify()`.

*Source : PHP.net – [password_hash](https://www.php.net/manual/fr/function.password-hash.php)*

### 2. Quelle est la différence entre une session et un jeton JWT ?

Avec une session, les informations de l'utilisateur sont conservées sur le serveur. Le navigateur reçoit simplement un identifiant de session, généralement stocké dans un cookie comme `PHPSESSID`.

Avec un JWT, les informations sont intégrées dans un jeton signé cryptographiquement, que le client transmet au serveur lors des requêtes.

Pour notre projet, qui utilise FlightPHP sans API externe, les sessions natives de PHP sont suffisantes et plus simples à mettre en place.

*Source : MDN Web Docs – [HTTP Cookies](https://developer.mozilla.org/fr/docs/Web/HTTP/Cookies)*

### 3. Pourquoi utiliser la pagination côté serveur ?

La pagination côté serveur permet de récupérer uniquement les données nécessaires pour afficher une page, au lieu de charger toute la liste en une seule fois.

Avec SQL, on peut utiliser `LIMIT` et `OFFSET` pour récupérer les résultats souhaités.

À l'inverse, la pagination côté client nécessite de charger toutes les données dans le navigateur avant de les répartir sur plusieurs pages. Cela peut devenir lourd lorsque la quantité de données augmente.

Pour notre application, la pagination côté serveur est donc le choix le plus adapté.

*Source : SQLite – [SELECT](https://www.sqlite.org/lang_select.html)*

### 4. Quelles tailles choisir pour les contrastes et les zones tactiles ?

Pour que le texte reste lisible, les recommandations WCAG niveau AA demandent un contraste d'au moins **4.5:1** entre le texte normal et son arrière-plan.

Pour les boutons et les autres éléments tactiles, une taille de **44 × 44 pixels** est une bonne référence pour faciliter leur utilisation, notamment sur mobile.

*Sources : [W3C – WCAG 2.1](https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html) et [Apple Human Interface Guidelines](https://developer.apple.com/design/human-interface-guidelines/)*

---

## 4. Partie B : Ventes, produits et expérience utilisateur

### Gestion des produits (Niveau 2)

- [ ] **`ProductModel` et `CategoryModel` :** mettre en place les opérations CRUD pour les produits et les catégories.
- [ ] **`ProductController` :** gérer les actions `index`, `create`, `store`, `edit` et `update`.
- [ ] **Vues à créer :**
  - `products/list.php` : afficher la liste des produits.
  - `products/form.php` : formulaire d'ajout et de modification, avec vérification des prix et des stocks.

### Gestion des commandes (Niveau 2)

- [ ] Créer `OrderModel` et `OrderLineModel`.
- [ ] **`OrderController` :**
  - [ ] Afficher les commandes avec des filtres par statut et un tri par date.
  - [ ] Lors de l'enregistrement d'une commande, utiliser une transaction SQL pour éviter de conserver des données incomplètes en cas d'erreur.
- [ ] **Vues à créer :**
  - [ ] `orders/list.php` : afficher les commandes avec les filtres, le tri et un message lorsqu'il n'y a aucun résultat.
  - [ ] `orders/form.php` : permettre d'ajouter plusieurs plats, calculer automatiquement le total avec JavaScript et éviter les envois multiples.
  - [ ] `orders/detail.php` : afficher les informations de la commande, le client, les lignes de commande et le montant total.

### Profil utilisateur (Niveau 2)

- [ ] Créer `ProfileController` et la vue `profile/index.php`.
- [ ] Permettre à l'utilisateur de modifier ses informations et son mot de passe. Pour changer le mot de passe, il devra d'abord saisir son ancien mot de passe.

### Retours et confort d'utilisation

- [ ] Mettre en place des messages de confirmation ou d'erreur (*Flash Messages*).
- [ ] Prévoir un affichage adapté lorsqu'une liste ne contient aucune donnée.
- [ ] Créer une page 403 pour informer l'utilisateur lorsqu'il essaie d'accéder à une page qui ne lui est pas autorisée.

### Recherches à faire (Partie B)

- [ ] En quoi consiste le problème N+1 et comment peut-on le résoudre ?
- [ ] Où faut-il vérifier les données saisies et comment éviter qu'un formulaire soit envoyé plusieurs fois ?
- [ ] Quelle est la différence entre l'authentification et l'autorisation ?
- [ ] Quels sont les différents états à prévoir pour un composant d'interface ?

---

## 5. Niveau 3 – Fonctionnalités bonus

Ces fonctionnalités seront réalisées si nous avons terminé les tâches principales à temps.

- [ ] **Partie A :** ajouter une fonctionnalité de récupération du mot de passe, avec génération d'un jeton et simulation de l'envoi d'un e-mail.
- [ ] **Partie B :** ajouter un historique des actions des utilisateurs (`AuditLog`) ou une corbeille permettant de récupérer les éléments supprimés (*Soft Delete*).

---

## 6. Organisation du travail avec Git

- **Branches :**
  - `main` : version stable du projet.
  - `dev` : branche utilisée pour regrouper les développements.
  - `feat/auth-clients` : travail de la Partie A.
  - `feat/products-orders` : travail de la Partie B.

- **Commits :** faire un commit après chaque fonctionnalité terminée et testée. Exemple : `feat(clients): ajout du CRUD et de la pagination`.

- **Pull Requests et fusion :** les modifications doivent d'abord être fusionnées dans `dev`. Nous testerons ensuite le fonctionnement de l'ensemble avant de mettre à jour `main`.
