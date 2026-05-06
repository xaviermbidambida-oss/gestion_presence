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
    $mot_de_passe = $_POST['mot_de_passe'];
    $statut = $_POST['statut'];

    // Rechercher l'utilisateur dans la base de données
    $sql = "SELECT * FROM utilisateurs WHERE matricule='$matricule' AND statut='$statut'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($mot_de_passe, $row['mot_de_passe'])) {
            if ($statut == 'Admin') {
                header("Location: admin_dashboard.html");
            } else {
                header("Location: employe_dashboard.html");
            }
        } else {
            echo "Mot de passe incorrect.";
        }
    } else {
        echo "Utilisateur non trouvé.";
    }
}

$conn->close();
?>
