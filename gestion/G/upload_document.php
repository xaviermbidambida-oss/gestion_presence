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
    $nom_document = $_POST['nom_document'];
    $mots_cles = $_POST['mots_cles'];
    $type_document = $_POST['type_document'];
    $fichier = addslashes(file_get_contents($_FILES['fichier']['tmp_name']));
    $date_chargement = date("Y-m-d");

    $sql = "INSERT INTO documents (nom_document, date_chargement, mots_cles, fichier, type_document)
            VALUES ('$nom_document', '$date_chargement', '$mots_cles', '$fichier', '$type_document')";

    if ($conn->query($sql) === TRUE) {
        echo "Document chargé avec succès.";
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
