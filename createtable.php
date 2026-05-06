$sql = "CREATE TABLE enregistrements (\n"

    . "    id INT AUTO_INCREMENT PRIMARY KEY,\n"

    . "    nom_utilisateur VARCHAR(50) NOT NULL,\n"

    . "    date DATE NOT NULL,\n"

    . "    heure_arrivee TIME NOT NULL,\n"

    . "    heure_depart TIME NOT NULL,\n"

    . "    pause INT NOT NULL,\n"

    . "    deplacement INT NOT NULL,\n"

    . "    commentaire TEXT,\n"

    . "    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n"

    . ");";