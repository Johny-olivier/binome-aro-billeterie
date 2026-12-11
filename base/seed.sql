-- Jeu de données de démonstration.
-- Tous les comptes utilisent le mot de passe : password
-- (hash bcrypt versionné, identique dans les tests).

INSERT INTO users (id, name, email, password, role, email_verified_at, created_at, updated_at) VALUES
(1, 'Aina Rakotomalala', 'admin@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur', datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days')),
(2, 'Marie Gérante', 'gerant@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gestionnaire', datetime('now', 'localtime', '-55 days'), datetime('now', 'localtime', '-55 days'), datetime('now', 'localtime', '-55 days')),
(3, 'Jean Serveur', 'serveur@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur', datetime('now', 'localtime', '-50 days'), datetime('now', 'localtime', '-50 days'), datetime('now', 'localtime', '-50 days')),
(4, 'Soa Serveuse', 'serveuse@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur', datetime('now', 'localtime', '-40 days'), datetime('now', 'localtime', '-40 days'), datetime('now', 'localtime', '-40 days'));

INSERT INTO customers (id, name, phone, email, created_at, updated_at, deleted_at) VALUES
(1, 'Jean Dupont', '034 12 345 67', 'jean.dupont@example.mg', datetime('now', 'localtime', '-45 days'), datetime('now', 'localtime', '-45 days'), NULL),
(2, 'Marie Curie', '032 45 678 90', 'marie.curie@example.mg', datetime('now', 'localtime', '-40 days'), datetime('now', 'localtime', '-40 days'), NULL),
(3, 'Rakoto Andriamalala', '033 11 222 33', 'rakoto.a@example.mg', datetime('now', 'localtime', '-32 days'), datetime('now', 'localtime', '-32 days'), NULL),
(4, 'Soa Razafindrabe', '034 55 666 77', 'soa.raza@example.mg', datetime('now', 'localtime', '-28 days'), datetime('now', 'localtime', '-28 days'), NULL),
(5, 'Naina Rakotondrabe', '032 88 999 00', 'naina.r@example.mg', datetime('now', 'localtime', '-20 days'), datetime('now', 'localtime', '-20 days'), NULL),
(6, 'Hery Randrianasolo', '033 77 888 99', 'hery.r@example.mg', datetime('now', 'localtime', '-15 days'), datetime('now', 'localtime', '-15 days'), NULL),
(7, 'Lucie Rasoanaivo', '034 66 777 88', 'lucie.r@example.mg', datetime('now', 'localtime', '-12 days'), datetime('now', 'localtime', '-12 days'), NULL),
(8, 'Tiana Rakoto', '032 33 444 55', 'tiana.r@example.mg', datetime('now', 'localtime', '-9 days'), datetime('now', 'localtime', '-9 days'), NULL),
(9, 'Faly Andriana', '033 44 555 66', 'faly.a@example.mg', datetime('now', 'localtime', '-5 days'), datetime('now', 'localtime', '-5 days'), NULL),
(10, 'Client partant', '034 00 111 22', 'partant@example.mg', datetime('now', 'localtime', '-4 days'), datetime('now', 'localtime', '-3 days'), datetime('now', 'localtime', '-3 days'));

INSERT INTO categories (id, name, created_at, updated_at, deleted_at) VALUES
(1, 'Entrées', datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(2, 'Plats', datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(3, 'Desserts', datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(4, 'Boissons', datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL);

INSERT INTO products (id, category_id, name, description, price, stock, created_at, updated_at, deleted_at) VALUES
(1, 1, 'Soupe du jour', 'Légumes de saison et herbes fraîches.', 6.00, 20, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(2, 1, 'Salade fraîche', 'Salade verte, tomates et vinaigrette maison.', 7.50, 4, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(3, 2, 'Steak frites', 'Steak grillé et frites maison.', 15.50, 30, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(4, 2, 'Burger Gargotte', 'Pain maison, viande, fromage et crudités.', 12.00, 25, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(5, 2, 'Plat du jour', 'Selon le marché du jour.', 11.00, 20, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(6, 2, 'Poisson grillé', 'Poisson frais et riz parfumé.', 13.50, 18, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(7, 2, 'Poulet rôti', 'Poulet rôti, légumes et riz.', 12.50, 22, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(8, 2, 'Frites maison', 'Pommes de terre fraîches, sel et herbes.', 3.50, 40, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(9, 3, 'Salade de fruits', 'Fruits de saison.', 5.50, 15, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(10, 3, 'Tarte du jour', 'Pâtisserie maison selon l’arrivage.', 6.50, 12, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(11, 4, 'Eau minérale', 'Bouteille de 50 cl.', 2.50, 60, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(12, 4, 'Jus maison', 'Jus de fruits frais pressés.', 3.00, 35, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(13, 4, 'Café', 'Café noir ou au lait.', 2.00, 50, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-60 days'), NULL),
(14, 4, 'Soda', 'Boisson gazeuse fraîche.', 3.00, 45, datetime('now', 'localtime', '-60 days'), datetime('now', 'localtime', '-1 day'), datetime('now', 'localtime', '-1 day'));

INSERT INTO orders (id, customer_id, user_id, status, total, created_at, updated_at) VALUES
(1, 1, 3, 'validated', 33.50, date('now', 'localtime') || ' 12:15:00', date('now', 'localtime') || ' 12:15:00'),
(2, 2, 3, 'delivered', 17.50, date('now', 'localtime') || ' 13:05:00', date('now', 'localtime') || ' 13:05:00'),
(3, 3, 3, 'draft', 18.00, date('now', 'localtime') || ' 09:40:00', date('now', 'localtime') || ' 09:40:00'),
(4, 4, 2, 'delivered', 33.00, date('now', 'localtime', '-1 day') || ' 19:30:00', date('now', 'localtime', '-1 day') || ' 19:30:00'),
(5, 5, 2, 'cancelled', 7.50, date('now', 'localtime', '-2 days') || ' 20:10:00', date('now', 'localtime', '-2 days') || ' 20:10:00'),
(6, 6, 3, 'delivered', 30.50, date('now', 'localtime', '-3 days') || ' 12:45:00', date('now', 'localtime', '-3 days') || ' 12:45:00'),
(7, 7, 3, 'validated', 13.50, date('now', 'localtime', '-5 days') || ' 13:20:00', date('now', 'localtime', '-5 days') || ' 13:20:00'),
(8, 1, 2, 'delivered', 60.00, date('now', 'localtime', '-8 days') || ' 19:00:00', date('now', 'localtime', '-8 days') || ' 19:00:00'),
(9, 8, 3, 'delivered', 21.00, date('now', 'localtime', '-12 days') || ' 12:10:00', date('now', 'localtime', '-12 days') || ' 12:10:00'),
(10, 2, 3, 'delivered', 34.00, date('now', 'localtime', '-20 days') || ' 18:40:00', date('now', 'localtime', '-20 days') || ' 18:40:00'),
(11, 4, 3, 'delivered', 13.00, date('now', 'localtime', '-25 days') || ' 12:30:00', date('now', 'localtime', '-25 days') || ' 12:30:00'),
(12, 6, 2, 'delivered', 29.00, date('now', 'localtime', '-30 days') || ' 13:15:00', date('now', 'localtime', '-30 days') || ' 13:15:00');

INSERT INTO order_lines (order_id, product_id, quantity, unit_price) VALUES
(1, 3, 2, 15.50),
(1, 11, 1, 2.50),
(2, 4, 1, 12.00),
(2, 9, 1, 5.50),
(3, 1, 3, 6.00),
(4, 6, 2, 13.50),
(4, 12, 2, 3.00),
(5, 2, 1, 7.50),
(6, 7, 2, 12.50),
(6, 9, 1, 5.50),
(7, 5, 1, 11.00),
(7, 11, 1, 2.50),
(8, 4, 4, 12.00),
(8, 12, 4, 3.00),
(9, 3, 1, 15.50),
(9, 9, 1, 5.50),
(10, 5, 2, 11.00),
(10, 1, 2, 6.00),
(11, 5, 1, 11.00),
(11, 13, 1, 2.00),
(12, 4, 2, 12.00),
(12, 11, 2, 2.50);


INSERT INTO order_status_history (order_id, old_status, new_status, changed_by, created_at)
SELECT id, NULL, 'draft', user_id, created_at FROM orders;
INSERT INTO order_status_history (order_id, old_status, new_status, changed_by, created_at)
SELECT id, 'draft', 'validated', 2, updated_at FROM orders WHERE status IN ('validated', 'delivered');
INSERT INTO order_status_history (order_id, old_status, new_status, changed_by, created_at)
SELECT id, 'validated', 'delivered', 2, updated_at FROM orders WHERE status = 'delivered';
INSERT INTO order_status_history (order_id, old_status, new_status, changed_by, created_at)
SELECT id, 'draft', 'cancelled', 2, updated_at FROM orders WHERE status = 'cancelled';
