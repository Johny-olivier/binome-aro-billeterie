# Modèle de données — Gargotte

Schéma canonique : `base/schema.sql`. Données de démonstration : `base/seed.sql`. Installation : `php bin/install.php`. SQLite : `database/gargotte.sqlite` (non commité).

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
```

## Attributs, types, clés, contraintes, choix

- **Identités** : `id INTEGER PRIMARY KEY AUTOINCREMENT` ; FK `customer_id`, `user_id`, `category_id`, `order_id`, `product_id`.
- **Users** : `name`, `email COLLATE NOCASE UNIQUE`, `password` haché, `role CHECK (utilisateur|gestionnaire|administrateur)` ; pas de suppression logique.
- **Customers** : `name` 2–100 applicatif, `phone` nullable, `email` nullable + valide, `deleted_at` suppression logique ; FK `orders.customer_id ON DELETE RESTRICT` ; historique conservé.
- **Categories** : `name COLLATE NOCASE UNIQUE`, `deleted_at` ; suppression logique ; `products.category_id ON DELETE RESTRICT` ; suppression bloquée si produits rattachés (y compris corbeille).
- **Products** : `price NUMERIC CHECK(price >= 0)`, `stock INTEGER CHECK(stock >= 0)`, `description`, `deleted_at`, `category_id`, `name` ; prix modifiable pour les produits sans historique affecté car `order_lines.unit_price` recopie le prix à la vente ; `orders` passe ; `order_lines.product_id ON DELETE RESTRICT`.
- **Orders** : `status CHECK(draft|validated|delivered|cancelled)`, `total NUMERIC CHECK(total >= 0)`, `created_at`, `updated_at`, `customer_id`, `user_id`. Total = `SUM(order_lines.quantity * order_lines.unit_price)`, recalculé dans la transaction. Commandes non supprimées ; annulation `cancelled`. Propriété `user_id` ; commande liée à un `customer_id` actif à la création.
- **OrderLine** : `order_id`, `product_id`, `quantity INTEGER CHECK(quantity > 0)`, `unit_price NUMERIC CHECK(unit_price >= 0)`, `UNIQUE(order_id, product_id)`, `order_id ON DELETE CASCADE`, `product_id ON DELETE RESTRICT`. Un même produit sur plusieurs lignes d'une même commande est fusionné + quantités cumulées (total produit ≤ 99) ; prix unitaire copié au moment de l'enregistrement, protégé contre la modification ultérieure du prix produit.
- **Index** : `idx_customers_name`, `idx_customers_email`, `idx_customers_deleted`, `idx_categories_deleted`, `idx_products_category`, `idx_products_name`, `idx_products_deleted`, `idx_orders_customer`, `idx_orders_user`, `idx_orders_status`, `idx_orders_created`, `idx_order_lines_order`, `idx_order_lines_product`.
- **Cardinalités** : un client passe plusieurs commandes ; une commande contient plusieurs lignes ; chaque ligne concerne un produit ; une commande = un client + un utilisateur ; un produit appartient à une catégorie. La suppression logique ne supprime pas les relations.
- **Intégrité** : `PRAGMA foreign_keys = ON`, transactions, `PRAGMA integrity_check`, `PRAGMA foreign_key_check`.
