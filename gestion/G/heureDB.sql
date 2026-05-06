CREATE TABLE heures_travail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    duree_pause TIME NOT NULL,
    duree_deplacement TIME NOT NULL,
    heures_travaillees TIME NOT NULL
);