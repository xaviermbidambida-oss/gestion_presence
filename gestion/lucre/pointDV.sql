CREATE DATABASE IF NOT EXISTS gestion;

USE gestion;

CREATE TABLE IF NOT EXISTS points_de_vente (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50),
  adresse TEXT,
  créé_par INT,
  zone VARCHAR(50),
  FOREIGN KEY (créé_par) REFERENCES utilisateurs(id)
);
