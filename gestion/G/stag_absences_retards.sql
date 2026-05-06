CREATE TABLE stagiaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    prenom VARCHAR(255) NOT NULL,
    date_naissance DATE NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    telephone INT NOT NULL,
    email VARCHAR(255) NOT NULL,
    etablissement VARCHAR(255) NOT NULL,
    filiere VARCHAR(255) NOT NULL,
    niveau_etudes VARCHAR(255) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    departement VARCHAR(255) NOT NULL,
    tuteur VARCHAR(255) NOT NULL,
    objet_stage TEXT NOT NULL,
    convention_stage VARCHAR(255) NOT NULL
);

CREATE TABLE absences_retards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stagiaire_id INT NOT NULL,
    date DATE NOT NULL,
    type ENUM('absence', 'retard') NOT NULL,
    justification VARCHAR(255),
    FOREIGN KEY (stagiaire_id) REFERENCES stagiaires(id)
);
