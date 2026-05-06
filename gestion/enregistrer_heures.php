<?php
// Connexion à la base de données
$host = 'localhost';
$user = 'root'; // Changez selon vos credentials
$password = '';
$dbname = 'gestion_presence';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Récupération des données
        $matricule = trim($_POST['matricule'] ?? '');
        $nom = trim($_POST['nom'] ?? '');
        $date = trim($_POST['date'] ?? '');
        $heure_debut = trim($_POST['heure_debut'] ?? '');
        $heure_fin = trim($_POST['heure_fin'] ?? '');
        $duree_pause = trim($_POST['duree_pause'] ?? '');
        $duree_deplacement = trim($_POST['duree_deplacement'] ?? '');

        // Valider les champs requis
        if (empty($matricule) || empty($nom) || empty($date) || empty($heure_debut) || empty($heure_fin)) {
            throw new Exception("Tous les champs obligatoires doivent être remplis. ❌");
        }

        // Calculer le total des heures travaillées
        $heure_debut_dt = new DateTime($heure_debut);
        $heure_fin_dt = new DateTime($heure_fin);
        $interval = $heure_debut_dt->diff($heure_fin_dt);
        $total_heures = $interval->h + ($interval->i / 60);

        // Enregistrement dans la base de données
        $sql = "INSERT INTO heures_travaillees (matricule, nom, date, heure_debut, heure_fin, duree_pause, duree_deplacement, total_heures)
                VALUES (:matricule, :nom, :date, :heure_debut, :heure_fin, :duree_pause, :duree_deplacement, :total_heures)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':matricule' => $matricule,
            ':nom' => $nom,
            ':date' => $date,
            ':heure_debut' => $heure_debut,
            ':heure_fin' => $heure_fin,
            ':duree_pause' => $duree_pause,
            ':duree_deplacement' => $duree_deplacement,
            ':total_heures' => $total_heures
        ]);

        // Redirection vers la page de confirmation
        header("Location: confirmationheures.php");
        exit();
    }
} catch (PDOException $e) {
    echo '<div class="alert alert-danger" role="alert">Erreur de base de données: ' . htmlspecialchars($e->getMessage()) . '</div>';
} catch (Exception $e) {
    echo '<div class="alert alert-danger" role="alert">Erreur: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
