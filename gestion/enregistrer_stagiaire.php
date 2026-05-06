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
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $date_naissance = $_POST['date_naissance'];
    $adresse = $_POST['adresse'];
    $telephone = $_POST['telephone'];
    $email = $_POST['email'];
    $etablissement = $_POST['etablissement'];
    $filiere = $_POST['filiere'];
    $niveau_etudes = $_POST['niveau_etudes'];
    $departement = $_POST['departement'];
    $tuteur = $_POST['tuteur'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    $objet_stage = $_POST['objet_stage'];

    // Gérer le fichier de convention de stage
    $convention_stage = null;
    if (isset($_FILES['convention_stage']) && $_FILES['convention_stage']['error'] == 0) {
        $target_dir = "uploads/";
        $convention_stage = $target_dir . basename($_FILES['convention_stage']['name']);
        move_uploaded_file($_FILES['convention_stage']['tmp_name'], $convention_stage);
    } else {
        // Assigner une valeur par défaut si le fichier n'est pas téléchargé
        $convention_stage = 'default_value';
    }

    $sql = "INSERT INTO stagiaires (nom, prenom, date_naissance, adresse, telephone, email, etablissement, filiere, niveau_etudes, departement, tuteur, date_debut, date_fin, objet_stage, convention_stage) 
            VALUES (:nom, :prenom, :date_naissance, :adresse, :telephone, :email, :etablissement, :filiere, :niveau_etudes, :departement, :tuteur, :date_debut, :date_fin, :objet_stage, :convention_stage)";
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
    $stmt->bindParam(':departement', $departement);
    $stmt->bindParam(':tuteur', $tuteur);
    $stmt->bindParam(':date_debut', $date_debut);
    $stmt->bindParam(':date_fin', $date_fin);
    $stmt->bindParam(':objet_stage', $objet_stage);
    $stmt->bindParam(':convention_stage', $convention_stage);

    if ($stmt->execute()) {
        echo "Stagiaire enregistré avec succès.";
    } else {
        echo "Erreur : " . $stmt->errorInfo()[2];
    }
}
?>
