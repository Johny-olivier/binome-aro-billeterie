# Modèle de données — Gargotte

Schéma canonique : `base/schema.sql`. Données de démonstration : `base/seed.sql`. Installation : `php bin/install.php`. SQLite : `database/gargotte.sqlite` (non commité). Après une mise à jour du schéma, relancez `php bin/install.php --force`.

Niveau 3 : tables ajoutées `password_reset_tokens`, `email_verification_tokens`, `audit_logs`, `order_status_history` et `user_preferences`. Colonne ajoutée sur `users` : `email_verified_at`.

Les jetons sont stockés hachés (SHA-256 du jeton aléatoire). Un jeton sert une fois et expire : 30 minutes pour un mot de passe, 24 heures pour une vérification d'adresse. `audit_logs` garde l'utilisateur, l'action, l'entité concernée et une courte description. Aucun mot de passe ni jeton n'y est écrit.

## Diagramme (Mermaid ER)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : "prend"
    CUSTOMERS ||--o{ ORDERS : "passe"
    CATEGORIES ||--o{ PRODUCTS : "classe"
    PRODUCTS ||--o{ ORDER_LINES : "apparaît dans"
    ORDERS ||--|{ ORDER_LINES : "contient"

    USERS {
        int id PK
        string name
        string email UK
        string password
        string role
        datetime created_at
        datetime updated_at
    }
    CUSTOMERS {
        int id PK
        string name
        string phone NULL
        string email NULL
        datetime created_at
        datetime updated_at
        datetime deleted_at NULL
    }
    CATEGORIES {
        int id PK
        string name UK
        datetime created_at
        datetime updated_at
        datetime deleted_at NULL
    }
    PRODUCTS {
        int id PK
        int category_id FK
        string name
        string description NULL
        numeric price
        int stock
        datetime created_at
        datetime updated_at
        datetime deleted_at NULL
    }
    ORDERS {
        int id PK
        int customer_id FK
        int user_id FK
        string status
        numeric total
        datetime created_at
        datetime updated_at
    }
    ORDER_LINES {
        int id PK
        int order_id FK
        int product_id FK
        int quantity
        numeric unit_price
    }
    PASSWORD_RESET_TOKENS ||--o{ USERS : "appartient à"
    EMAIL_VERIFICATION_TOKENS ||--o{ USERS : "appartient à"
    AUDIT_LOGS }o--|| USERS : "écrit par"
    ORDER_STATUS_HISTORY }o--|| ORDERS : "concerne"
    USER_PREFERENCES ||--|| USERS : "préférences de"
```

## Attributs, types, clés, contraintes, choix

- Identités : `id INTEGER PRIMARY KEY AUTOINCREMENT`. Clés étrangères : `customer_id`, `user_id`, `category_id`, `order_id`, `product_id`.
- Users. Nom, e-mail unique sans tenir compte de la casse, mot de passe haché. Rôle `utilisateur`, `gestionnaire` ou `administrateur`. Pas de suppression logique. Table `users`.
- Customers. Nom obligatoire (2–100). Téléphone + e-mail facultatifs. E-mail valide. `deleted_at`. Les commandes anciennes restent. `orders.customer_id` ne peut pas être supprimé tant qu'il est utilisé. Table `customers`.
- Categories. `name COLLATE NOCASE UNIQUE`. `deleted_at`. Suppression logique. `products.category_id` protégé. On ne peut pas supprimer une catégorie si des produits y sont encore rattachés, même dans la corbeille. Table `categories`.
- Products. `name`. `description`. `price NUMERIC CHECK(price >= 0)`. `stock INTEGER CHECK(stock >= 0)`. `category_id`. `deleted_at`. Prix acceptés 0..99 999. Stock entier 0..99 999. On peut changer le prix d'un produit sans réécrire les anciennes commandes. `order_lines.product_id ON DELETE RESTRICT`. Table `products`.
- Orders. `customer_id`. `user_id`. `status CHECK(draft|validated|delivered|cancelled)`. `total NUMERIC CHECK(total >= 0)`. `created_at`. `updated_at`. Le total = `SUM(order_lines.quantity * order_lines.unit_price)`, recalculé dans la transaction. Les commandes ne sont pas supprimées ; elles peuvent être annulées. `user_id` indique qui a pris la commande. `customer_id` désigne un client actif à la création. Table `orders`.
- OrderLine. `order_id`. `product_id`. `quantity INTEGER CHECK(quantity > 0)`. `unit_price NUMERIC CHECK(unit_price >= 0)`. `UNIQUE(order_id, product_id)`. `order_id ON DELETE CASCADE`. `product_id ON DELETE RESTRICT`. Si le même produit apparaît plusieurs fois dans une commande, les lignes sont fusionnées et les quantités additionnées. Total par produit ≤ 99. On recopie le prix au moment de l'enregistrement. Table `order_lines`.
- Index. `idx_customers_name`. `idx_customers_email`. `idx_customers_deleted`. `idx_categories_deleted`. `idx_products_category`. `idx_products_name`. `idx_products_deleted`. `idx_orders_customer`. `idx_orders_user`. `idx_orders_status`. `idx_orders_created`. `idx_order_lines_order`. `idx_order_lines_product`.
- Cardinalités. Un client passe plusieurs commandes. Une commande contient plusieurs lignes. Chaque ligne concerne un produit. Une commande = un client + un utilisateur. Un produit appartient à une catégorie. La suppression logique ne supprime pas les relations.
- Intégrité. `PRAGMA foreign_keys = ON`. Transactions. `PRAGMA integrity_check`. `PRAGMA foreign_key_check`.
