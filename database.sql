CREATE DATABASE IF NOT EXISTS stock_db DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE stock_db;

CREATE TABLE produit (
    id_produit INT AUTO_INCREMENT PRIMARY KEY,
    nom_produit VARCHAR(100) NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    stock_min INT DEFAULT 0,
    description TEXT
);

CREATE TABLE utilisateur (
    id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100),
    numero VARCHAR(10),
    login VARCHAR(20),
    mdp VARCHAR(20),
    role VARCHAR(20)
);

CREATE TABLE commande (
    id_commande INT AUTO_INCREMENT PRIMARY KEY,
    code_commande VARCHAR(30),
    date_commande DATETIME NOT NULL,
    montant_total DECIMAL(10,2) DEFAULT 0,
    id_utilisateur INT,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id_utilisateur)
);

CREATE TABLE ligne_commande (
    id_ligne INT AUTO_INCREMENT PRIMARY KEY,
    id_commande INT NOT NULL,
    id_produit INT NOT NULL,
    quantite INT NOT NULL,
    prix_vente DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_commande) REFERENCES commandes(id_commande),
    FOREIGN KEY (id_produit) REFERENCES produits(id_produit)
);

CREATE TABLE entrees_stock (
    id_entree INT AUTO_INCREMENT PRIMARY KEY,
    id_produit INT NOT NULL,
    quantite_entree INT NOT NULL,
    date_entree DATETIME NOT NULL,
    fournisseur VARCHAR(100),
    FOREIGN KEY (id_produit) REFERENCES produits(id_produit)
);

CREATE TABLE sorties_stock (
    id_sortie INT AUTO_INCREMENT PRIMARY KEY,
    id_produit INT NOT NULL,
    quantite_sortie INT NOT NULL,
    FOREIGN KEY (id_produit) REFERENCES produits(id_produit)
);
