# 🍽️ Projet Gargotte - Roadmap et Répartition des tâches

Ce document définit l'intégralité des fonctionnalités attendues pour l'application de gestion de la Gargotte, conformément au cahier des charges. Il sert de feuille de route pour le binôme.

## 🛠️ Stack Technique
- **Framework** : FlightPHP (MVC strict, pas de couche Service).
- **Base de données** : SQLite (PDO).
- **Frontend** : HTML/CSS/JS natif (intégration d'un graphique léger type Chart.js).

---

## 🔐 1. Matrice des Droits (RBAC)
*À implémenter dans le `AuthMiddleware` et les vues.*

| Action | Visiteur | Utilisateur (Serveur) | Gestionnaire (Gérant) | Administrateur |
| :--- | :---: | :---: | :---: | :---: |
| **Voir la page de connexion** | ✅ | ✅ | ✅ | ✅ |
| **Se connecter / S'inscrire** | ✅ | ✅ | ✅ | ✅ |
| **Voir le Tableau de bord** | ❌ | ❌ | ✅ | ✅ |
| **Créer/Modifier un Client** | ❌ | ✅ | ✅ | ✅ |
| **Supprimer un Client** | ❌ | ❌ | ✅ | ✅ |
| **Voir les Produits (Carte)** | ❌ | ✅ | ✅ | ✅ |
| **Créer/Modifier un Produit** | ❌ | ❌ | ✅ | ✅ |
| **Créer une Commande** | ❌ | ✅ | ✅ | ✅ |
| **Changer statut / Supprimer Commande**| ❌ | ❌ | ✅ | ✅ |
| **Gérer les comptes (Users)** | ❌ | ❌ | ❌ | ✅ |

---

## 🤝 2. Tâches Communes (À faire à deux)

### 🎨 A. Design & Interface (Livrable : Maquettes & Charte)
- [ ] **Personas & Parcours** : Rédiger 2 personas (ex: Jean le serveur, Marie la gérante) et décrire leur parcours utilisateur.
- [ ] **Charte graphique** : Définir 2 couleurs principales, 1 police lisible, et le logo de la Gargotte.
- [ ] **Maquettes** : Dessiner les écrans clés (Login, Dashboard, Liste clients, Formulaire commande).
- [ ] **Accessibilité** : Vérifier les contrastes (ratio 4.5:1) et les zones tactiles (min 44x44px pour les boutons).
- [ ] **Design System** : Définir les états des composants (normal, hover, disabled, loading).

### 🗄️ B. Base de données & Configuration
- [ ] Créer le schéma SQL (`users`, `customers`, `categories`, `products`, `orders`, `order_lines`).
- [ ] Créer le jeu de données `seed.sql` (1 admin, 1 gérant, 1 serveur, 5 clients, 10 plats).
- [ ] Configurer `public/index.php` (connexion PDO SQLite), `routes.php` et le `SecurityHeadersMiddleware`.
- [ ] Créer le `layout.php` global (menu de navigation dynamique selon le rôle).

### 📝 C. Documentation & Démonstration
- [ ] Rédiger le `README.md` (installation, choix techniques justifiés).
- [ ] Compiler les recherches de chaque membre dans un fichier `recherche.md`.
- [ ] **Préparer le scénario de démo** : s'inscrire -> créer client -> créer commande -> filtrer -> tenter action interdite -> supprimer -> dashboard.

---

## 🧑‍💻 3. Partie A (hectorfresh) : Socle, Sécurité, Clients & Dashboard

### 🔐 Authentification (Niveau 1)
- [ ] `UserModel` : `findByEmail`, `create`, `updatePassword`.
- [ ] `AuthController` : 
  - [ ] Afficher le formulaire de connexion et d'**inscription**.
  - [ ] Connexion : vérifier via `password_verify` et créer la session.
  - [ ] Déconnexion : détruire la session.
- [ ] `AuthMiddleware` : Bloquer l'accès aux routes `/admin/*` si non connecté.

### 👥 Gestion des Clients (Niveau 1)
- [ ] `CustomerModel` : `getAll` (avec recherche `LIKE` et pagination `LIMIT/OFFSET`), `getById`, `create`, `update`, `delete`.
- [ ] `CustomerController` : Gérer les actions (index, create, store, show, edit, update, delete).
- [ ] Vues : `customers/list.php` (recherche + pagination + état vide), `customers/form.php`, `customers/detail.php` (infos + historique commandes).
- [ ] Sécurité : Gérer la 404 si l'ID n'existe pas, confirmation de suppression.

### 📊 Tableau de bord (Niveau 2)
- [ ] `DashboardController` : Requêtes SQL pour le CA du jour et les commandes en cours.
- [ ] Vue : `dashboard/index.php` avec un graphique (ex: ventes par catégorie).

# Note de recherche - Partie A (Socle & Sécurité)

## 1. Comment stocker un mot de passe en sécurité ?
Il ne faut jamais stocker un mot de passe en clair. Il faut utiliser une fonction de hachage lente et salée. En PHP, la fonction native `password_hash()` avec l'algorithme `PASSWORD_BCRYPT` est recommandée. Elle génère un "sel" (salt) aléatoire de manière automatique, ce qui protège contre les attaques par table de correspondance (rainbow tables). La vérification se fait ensuite avec `password_verify()`.
*Source : PHP.net - `password_hash` (https://www.php.net/manual/fr/function.password-hash.php)*

## 2. Session ou jeton (JWT) : quelle différence ?
Une session est "stateful" : les données de l'utilisateur sont stockées sur le serveur, et le client ne reçoit qu'un identifiant (cookie `PHPSESSID`). Un jeton (JWT) est "stateless" : les données sont stockées côté client et signées cryptographiquement. Pour ce projet (monolithe FlightPHP sans API externe), la session PHP native est plus simple, plus sécurisée par défaut et parfaitement adaptée.
*Source : MDN Web Docs - HTTP Cookies & Sessions (https://developer.mozilla.org/fr/docs/Web/HTTP/Cookies)*

## 3. Pagination côté client ou côté serveur ?
La pagination côté serveur est recommandée. Elle consiste à utiliser les clauses SQL `LIMIT` et `OFFSET` pour ne récupérer que les données nécessaires à l'affichage d'une page. La pagination côté client charge toutes les données en une fois via JavaScript, ce qui surcharge le réseau et la mémoire du navigateur si la base de données grandit. Pour une application de gestion, le serveur est indispensable.
*Source : FlightPHP Documentation - Database (https://docs.flightphp.com/learn/database)*

## 4. Contraste minimal recommandé et taille des zones tactiles.
Selon les normes d'accessibilité WCAG (niveau AA), le ratio de contraste minimal entre le texte et son arrière-plan doit être de **4.5:1** (pour le texte normal). Pour les zones tactiles (boutons, liens), la taille minimale recommandée est de **44x44 pixels** afin de garantir une bonne ergonomie sur les écrans mobiles et pour les personnes ayant des troubles moteurs.
*Source : W3C - WCAG 2.1 (https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html) & Apple Human Interface Guidelines (https://developer.apple.com/design/human-interface-guidelines/)*
---

## 🧑‍💻 4. Partie B () : Ventes, Produits & UX

### 🍽️ Gestion des Produits (Niveau 2)
- [ ] `ProductModel` & `CategoryModel` : CRUD complet.
- [ ] `ProductController` : Actions associées (index, create, store, edit, update).
- [ ] Vues : `products/list.php`, `products/form.php` (validation des prix et stocks).

### 🧾 Gestion des Commandes (Niveau 2)
- [ ] `OrderModel` & `OrderLineModel`.
- [ ] `OrderController` : 
  - [ ] Index avec filtres (statut) et tri (date).
  - [ ] Store : **Utilisation d'une transaction SQL** (Rollback en cas d'erreur).
- [ ] Vues : 
  - [ ] `orders/list.php` (tri, filtres, état vide).
  - [ ] `orders/form.php` : Interface dynamique (ajout de plats, calcul du total en JS, **anti double-clic**).
  - [ ] `orders/detail.php` : Affichage des données liées (Client + Lignes + Total).

### 👤 Profil Utilisateur (Niveau 2)
- [ ] `ProfileController` & vue `profile/index.php`.
- [ ] Modification du profil et du mot de passe (exiger l'ancien mot de passe).

### 🎨 Retours Utilisateurs (UX)
- [ ] Créer un système de "Flash Messages" (succès/erreur).
- [ ] Gérer les "États vides" (Empty states) sur les listes.
- [ ] Créer une page 403 (Accès interdit) propre.

### 📝 Recherche (Partie B)
- [ ] *En quoi consiste le problème N+1 et comment le résoudre ?*
- [ ] *Où valider les données et comment éviter le double envoi ?*
- [ ] *Authentification et autorisation : quelle différence ?*
- [ ] *Quels états faut-il dessiner pour un composant ?*

---

## 🌟 5. Niveau 3 (Bonus - Si avance)
- [ ] **Partie A** : Mot de passe oublié (génération de token et simulation d'email).
- [ ] **Partie B** : Journal des actions (`AuditLog`) ou Corbeille (Soft Delete).

---

## 🐙 6. Workflow Git (Rappel Binôme)
*   **Branches** : `main` (stable), `dev` (intégration), `feat/auth-clients` (A), `feat/products-orders` (B).
*   **Commits** : Dès qu'une case est cochée et testée. Ex: `feat(clients): ajout du CRUD et de la pagination`.
*   **Pull Request / Merge** : Toujours merger sur `dev` et tester ensemble avant de passer sur `main`.