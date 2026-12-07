-- On supprime les anciens utilisateurs de test

-- On insère les utilisateurs avec un VRAI hash Bcrypt pour le mot de passe "password"
INSERT INTO users (email, password, role) VALUES 
('admin@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrateur'),
('gerant@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'gestionnaire'),
('serveur@gargotte.fr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'utilisateur');

INSERT INTO customers (name, phone, email) VALUES 
('Jean Dupont', '0601020304', 'jean@email.com'), 
('Marie Curie', '0605060708', 'marie@email.com');

INSERT INTO categories (name) VALUES ('Entrées'), ('Plats'), ('Desserts');

INSERT INTO products (category_id, name, price, stock) VALUES 
(2, 'Steak frites', 15.50, 50), 
(2, 'Burger Gargotte', 12.00, 30);