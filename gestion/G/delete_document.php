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

if (isset($_GET['id'])) {
    $document_id = $_GET['id'];

    $sql = "DELETE FROM documents WHERE id='$document_id'";
    if ($conn->query($sql) === TRUE) {
        echo "Document supprimé avec succès.";
    } else {
        echo "Erreur: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
