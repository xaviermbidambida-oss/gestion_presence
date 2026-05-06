CREATE TABLE rapports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type_rapport VARCHAR(50) NOT NULL,
    date_creation DATE NOT NULL,
    contenu TEXT NOT NULL
);
