<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "GestionD";

// Créer une connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['generate_user_report'])) {
        $report = "Rapport des Utilisateurs\n\n";
        $result = $conn->query("SELECT * FROM utilisateurs ORDER BY service ASC");

        while ($row = $result->fetch_assoc()) {
            $report .= "Matricule: " . $row['matricule'] . "\nNom: " . $row['nom'] . " " . $row['prenom'] . "\nService: " . $row['service'] . "\n\n";
        }

        file_put_contents('rapport_utilisateurs.txt', $report);
        echo "Rapport des utilisateurs généré avec succès.";
    }

    if (isset($_POST['generate_document_report'])) {
        $report = "Rapport des Documents\n\n";
        $result = $conn->query("SELECT * FROM documents ORDER BY date_chargement DESC");

        while ($row = $result->fetch_assoc()) {
            $report .= "Nom: " . $row['nom_document'] . "\nDate de Chargement: " . $row['date_chargement'] . "\nMots Clés: " . $row['mots_cles'] . "\n\n";
        }

        file_put_contents('rapport_documents.txt', $report);
        echo "Rapport des documents généré avec succès.";
    }
}

$conn->close();
?>
