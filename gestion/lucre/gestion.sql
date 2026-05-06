CREATE DATABASE gestion;

USE gestion;

-- Table pour les zones avec coordonnées
CREATE TABLE zones (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom_zone VARCHAR(50) UNIQUE,
  lat DECIMAL(10, 8),
  lng DECIMAL(11, 8),
  agent_nom VARCHAR(100)
);

-- Table pour les utilisateurs
CREATE TABLE utilisateurs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50),
  prénom VARCHAR(50),
  matricule VARCHAR(15) UNIQUE,
  mot_de_passe VARCHAR(255),
  rôle ENUM('agent_de_terrain', 'admin_de_service', 'admin_de_région', 'admin_application'),
  zone_id INT,
  FOREIGN KEY (zone_id) REFERENCES zones(id)
);
