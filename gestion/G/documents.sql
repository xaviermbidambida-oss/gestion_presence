CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_document VARCHAR(100) NOT NULL,
    date_chargement DATE NOT NULL,
    mots_cles TEXT NOT NULL,
    fichier LONGBLOB NOT NULL
);
