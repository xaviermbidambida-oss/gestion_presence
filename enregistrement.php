<?php
// Connexion à la base de données avec PDO
$host = 'localhost';
$user = 'root'; // Changez selon vos credentials
$password = '';
$dbname = 'gestion_presence';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Récupération des données
$matricule = $_POST['matricule'];
$nom = $_POST['nom'];
$date = $_POST['date'];
$heure_debut = $_POST['heure_debut'];
$heure_fin = $_POST['heure_fin'];
$duree_pause = $_POST['duree_pause'];
$duree_deplacement = $_POST['duree_deplacement'];

// Calcul des heures travaillées
$debut = new DateTime($heure_debut);
$fin = new DateTime($heure_fin);
$interval = $debut->diff($fin);
$heures_travaillees = $interval->format('%H:%I');

// Conversion en heures décimales pour le total
list($h, $m) = explode(':', $heures_travaillees);
$total_heures = $h + ($m / 60);

// Enregistrement dans la base de données avec requête préparée
$sql = "INSERT INTO heures_travaillees (matricule, nom, date, heure_debut, heure_fin, duree_pause, duree_deplacement, total_heures)
        VALUES (:matricule, :nom, :date, :heure_debut, :heure_fin, :duree_pause, :duree_deplacement, :total_heures)";

$stmt = $conn->prepare($sql);
$stmt->bindParam(':matricule', $matricule);
$stmt->bindParam(':nom', $nom);
$stmt->bindParam(':date', $date);
$stmt->bindParam(':heure_debut', $heure_debut);
$stmt->bindParam(':heure_fin', $heure_fin);
$stmt->bindParam(':duree_pause', $duree_pause);
$stmt->bindParam(':duree_deplacement', $duree_deplacement);
$stmt->bindParam(':total_heures', $total_heures);

if ($stmt->execute()) {
    // Message d'encouragement
    $nbHeuresJournalières = 8; // Heures souhaitées par jour

    // Calcul des heures travaillées
    $totalMinutes = $h * 60 + $m;
    $objectifMinutes = $nbHeuresJournalières * 60;

    if ($totalMinutes >= ($objectifMinutes * 0.75)) {
        $message = "Bravo, vous avez bien travaillé aujourd'hui ! 👍";
    } else {
        $message = "Ne perdez pas de vue vos objectifs ! 📅";
    }
    
    echo "<div class='alert alert-success text-center'>$message</div>";
} else {
    echo "<div class='alert alert-danger text-center'>Erreur: Une erreur est survenue lors de l'enregistrement.</div>";
}

$conn = null; // Déconnexion
?>
