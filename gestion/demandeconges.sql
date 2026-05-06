CREATE TABLE demandes_conges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    type_conge VARCHAR(50) NOT NULL,
    objet TEXT NOT NULL,
    statut VARCHAR(50) DEFAULT 'En attente',
    duree_conge INT NOT NULL,
    date_demande DATE NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
