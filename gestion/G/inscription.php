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
    $matricule = $_POST['matricule'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT); // Hasher le mot de passe
    $statut = $_POST['statut'];
    $service = $_POST['service'];

    // Vérifier si le matricule ou le mot de passe existe déjà
    $check_query = "SELECT * FROM utilisateurs WHERE matricule='$matricule'";
    $result = $conn->query($check_query);

    if ($result->num_rows > 0) {
        echo "Le matricule existe déjà.";
    } else {
        // Insérer l'utilisateur dans la base de données
        $sql = "INSERT INTO utilisateurs (matricule, nom, prenom, email, mot_de_passe, statut, service)
                VALUES ('$matricule', '$nom', '$prenom', '$email', '$mot_de_passe', '$statut', '$service')";

        if ($conn->query($sql) === TRUE) {
            echo "Inscription réussie.";
        } else {
            echo "Erreur: " . $sql . "<br>" . $conn->error;
        }
    }
}

$conn->close();
?>
