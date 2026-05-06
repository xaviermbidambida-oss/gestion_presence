CREATE DATABASE gestion_presence;

USE gestion_presence;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    statut ENUM('Employé', 'Administrateur', 'Super Administrateur') NOT NULL,
    service VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tentatives_echouees INT DEFAULT 0,  -- Ajout de la colonne tentatives échouées
    compte_bloque BOOLEAN DEFAULT FALSE  -- Ajout de la colonne pour bloquer le compte
);
