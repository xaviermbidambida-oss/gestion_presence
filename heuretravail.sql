CREATE TABLE heures_travail (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    heure_debut TIME NOT NULL,
    heure_fin TIME NOT NULL,
    duree VARCHAR(10),
    duree_pause VARCHAR(10),
    duree_deplacement VARCHAR(10)
);