-- Active: 1797874964041@@127.0.0.1@3306@shopmanager

CREATE DATABASE IF NOT EXISTS shopmanager;
USE shopmanager;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);

SHOW TABLES;
CREATE TABLE tags (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(250) NOT NULL,
    description VARCHAR(500),
    prix DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    quantite INT NOT NULL CHECK (quantite >= 0),
    image VARCHAR(255),
    category_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE produit_tag(
    products_id INT NOT NULL,
    tags_id INT NOT NULL,
    PRIMARY KEY (products_id, tags_id),
    FOREIGN KEY (products_id) REFERENCES products(id),
    FOREIGN KEY (tags_id) REFERENCES tags(id)
);
SHOW TABLES;
INSERT INTO categories (nom) VALUES
('Informatique'),
('Bureau'),
('Accessoires'),
('Gaming'),
('Telephonie');

INSERT INTO tags (nom) VALUES
('Nouveau'),
('Promotion'),
('Populaire'),
('Meilleure vente'),
('Offre speciale');

INSERT INTO products
(nom, description, prix, quantite, image, category_id)
VALUES
('Ordinateur HP', 'Ordinateur portable HP avec processeur Intel Core i5', 6500.00, 10, 'hp.jpg', 1),

('Souris Logitech', 'Souris sans fil Logitech', 150.00, 30, 'souris.jpg', 3),

('Clavier mecanique', 'Clavier mecanique RGB pour gaming', 450.00, 15, 'clavier.jpg', 4),

('Ecran Samsung', 'Ecran Samsung 24 pouces Full HD', 1800.00, 8, 'ecran.jpg', 1),

('Chaise de bureau', 'Chaise confortable et ergonomique', 1200.00, 12, 'chaise.jpg', 2),

('Casque Gaming', 'Casque audio avec microphone', 350.00, 20, 'casque.jpg', 4),

('Telephone Samsung', 'Smartphone Samsung avec 128GB', 3200.00, 7, 'telephone.jpg', 5),

('Tapis de souris', 'Tapis de souris gaming XXL', 100.00, 25, 'tapis.jpg', 3);
INSERT INTO produit_tag (products_id, tags_id) VALUES
(1, 1),
(1, 3),
(2, 2),
(2, 3),
(3, 1),
(3, 4),
(4, 3),
(5, 2),
(6, 1),
(6, 5),
(7, 4),
(8, 2);

SELECT * FROM categories;

SELECT * FROM tags;

SELECT * FROM products;

SELECT * FROM produit_tag;

