CREATE TABLE heures_travaillees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  matricule VARCHAR(255) NOT NULL,
  nom VARCHAR(255) NOT NULL,
  date DATE NOT NULL,
  heure_debut TIME NOT NULL,
  heure_fin TIME NOT NULL,
  duree_pause TIME,
  duree_deplacement TIME,
  total_heures DECIMAL(4,2)
);

