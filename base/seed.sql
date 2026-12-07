-- Le mot de passe pour tous les comptes est 'password' (Haché avec BCRYPT)
INSERT INTO users (email, password, role) VALUES 
('admin@gargotte.fr', '$2y$10$e.7...', 'administrateur'),
('gerant@gargotte.fr', '$2y$10$e.7...', 'gestionnaire'),
('serveur@gargotte.fr', '$2y$10$e.7...', 'utilisateur');

INSERT INTO customers (name, phone, email) VALUES 
('Jean Dupont', '0601020304', 'jean@email.com'), 
('Marie Curie', '0605060708', 'marie@email.com');

INSERT INTO categories (name) VALUES ('Entrées'), ('Plats'), ('Desserts');

INSERT INTO products (category_id, name, price, stock) VALUES 
(2, 'Steak frites', 15.50, 50), 
(2, 'Burger Gargotte', 12.00, 30);