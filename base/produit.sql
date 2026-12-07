CREATE TABLE produit(
    id INTEGER PRIMARY KEY AUTOINCREMENT, 
    nom VARCHAR(50), 
    prix REAL
);


INSERT INTO produit(nom, prix) VALUES("riz", 200);
INSERT INTO produit(nom, prix) VALUES("eau", 50);