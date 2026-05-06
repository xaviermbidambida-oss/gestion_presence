<?php
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $etablissement = $_POST['etablissement'];
    $filiere = $_POST['filiere'];
    $niveau_etudes = $_POST['niveau_etudes'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $departement = $_POST['departement'];
    $tuteur = $_POST['tuteur'];
    $objet_stage = $_POST['objet_stage'];

    $convention_stage = null;
    if (isset($_FILES['convention_stage']) && $_FILES['convention_stage']['error'] == 0) {
        $target_dir = "uploads/";
        $convention_stage = $target_dir . basename($_FILES['convention_stage']['name']);
        move_uploaded_file($_FILES['convention_stage']['tmp_name'], $convention_stage);
    }

    $sql = "UPDATE stagiaires SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, adresse = :adresse, telephone = :telephone, email = :email, etablissement = :etablissement, filiere = :filiere, niveau_etudes = :niveau_etudes, date_debut = :date_debut, date_fin = :date_fin, departement = :departement, tuteur = :tuteur, objet_stage = :objet_stage, convention_stage = IFNULL(:convention_stage, convention_stage) WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':date_naissance', $date_naissance);
    $stmt->bindParam(':adresse', $adresse);
    $stmt->bindParam(':telephone', $telephone);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':etablissement', $etablissement);
    $stmt->bindParam(':filiere', $filiere);
    $stmt->bindParam(':niveau_etudes', $niveau_etudes);
    $stmt->bindParam(':date_debut', $date_debut);
    $stmt->bindParam(':date_fin', $date_fin);
    $stmt->bindParam(':departement', $departement);
    $stmt->bindParam(':tuteur', $tuteur);
    $stmt->bindParam(':objet_stage', $objet_stage);
    if ($convention_stage !== null) {
        $stmt->bindParam(':convention_stage', $convention_stage);
    } else {
        $stmt->bindValue(':convention_stage', NULL, PDO::PARAM_NULL);
    }
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success mt-3'>Stagiaire mis à jour avec succès.</div>";
        
    } else {
        echo "<div class='alert alert-danger mt-3'>Erreur : " . $stmt->errorInfo()[2] . "</div>";
    }
}
?>
