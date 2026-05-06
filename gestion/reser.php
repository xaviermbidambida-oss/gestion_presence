<?php
// Connexion à la base de données en utilisant PDO
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'gestion_presence';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    // Définir le mode d'erreur de PDO sur Exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$matricule_rapport = $_POST['matricule_rapport'];

try {
    // Correction du nom de la table de 'heures_travail' à 'heures_travaillees'
    $sql = "SELECT * FROM heures_travaillees WHERE matricule = :matricule";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':matricule', $matricule_rapport, PDO::PARAM_STR);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "<h2>Rapport pour le matricule: $matricule_rapport</h2>";
        echo "<table class='table table-striped'><tr><th>Date</th><th>Heures Travaillées</th></tr>";

        $totalMinutes = 0;

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Assurez-vous d'utiliser la bonne colonne pour les heures travaillées
            $totalHeures = $row['total_heures']; // Utilisez total_heures de la table
            echo "<tr><td>" . htmlspecialchars($row['date']) . "</td><td>" . htmlspecialchars($totalHeures) . " h</td></tr>";
            $totalMinutes += $totalHeures * 60; // Convertir heures en minutes pour le total
        }

        echo "</table>";

        // Calcul du nombre d'heures hebdomadaires
        $nbHeuresHebdomadaires = 40; // Objectif hebdomadaire en heures

        // Vérification des heures travaillées
        if ($totalMinutes >= (0.75 * $nbHeuresHebdomadaires * 60)) {
            echo "<div class='alert alert-success'>Bravo, vous avez atteint votre objectif hebdomadaire ! 🎉</div>";
        } elseif ($totalMinutes < (0.5 * $nbHeuresHebdomadaires * 60)) {
            echo "<div class='alert alert-danger'>Vous devez travailler plus pour atteindre votre objectif ! ❌</div>";
        } else {
            echo "<div class='alert alert-warning'>Continuez à travailler pour atteindre votre objectif hebdomadaire ! ⚠️</div>";
        }

        // Fonctionnalité d'impression
        echo "<button onclick='window.print()'>Imprimer le rapport 🖨</button>";

    } else {
        echo "<div class='alert alert-danger'>Aucune donnée trouvée pour ce matricule.</div>";
    }
} catch (PDOException $e) {
    echo "Erreur lors de l'exécution de la requête: " . $e->getMessage();
}

$conn = null; // Fermer la connexion
?>
<?php
// Connexion à la base de données en utilisant PDO
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'gestion_presence';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$matricule_rapport = $_POST['matricule_rapport'] ?? '';

try {
    // Obtenir le nom de l'utilisateur à partir du matricule
    $sqlNom = "SELECT nom FROM users WHERE matricules = :matricules";
    $stmtNom = $conn->prepare($sqlNom);
    $stmtNom->bindParam(':matricules', $matricule_rapport, PDO::PARAM_STR);
    $stmtNom->execute();

    $users = $stmtNom->fetch(PDO::FETCH_ASSOC);

    if ($users) {
        $nom = htmlspecialchars($users['nom']);

        // Récupérer les heures travaillées
        $sql = "SELECT date, SUM(total_heures) as total_heures 
                FROM heures_travaillees 
                WHERE matricule = :matricule 
                GROUP BY date";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':matricule', $matricule_rapport, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            echo "<h2>Rapport pour le matricule: $matricule_rapport ($nom)</h2>";
            echo "<table class='table table-striped'>";
            echo "<tr><th>Date</th><th>Heures Travaillées</th></tr>";

            $totalMinutes = 0;
            $totalHeuresSup = 0;

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $totalHeures = $row['total_heures'];
                echo "<tr><td>" . htmlspecialchars($row['date']) . "</td><td>" . htmlspecialchars($totalHeures) . " h</td></tr>";
                $totalMinutes += $totalHeures * 60; // Convertir heures en minutes pour le total

                // Comptage des heures supplémentaires
                if ($totalHeures > 40) {
                    $heuresSup = $totalHeures - 40;
                    $totalHeuresSup += $heuresSup;
                }
            }

            echo "</table>";

            // Évaluation des performances
            if ($stmt->rowCount() >= 5) {
                echo "<div class='alert alert-info'>Vous avez atteint 5 jours de travail, le compteur redémarre !</div>";
            }

            // Objectif hebdomadaire en heures
            $nbHeuresHebdomadaires = 40; 
            if ($totalMinutes >= (0.75 * $nbHeuresHebdomadaires * 60)) {
                echo "<div class='alert alert-success'>Bravo, vous avez atteint votre objectif hebdomadaire ! 🎉</div>";
            } elseif ($totalMinutes < (0.5 * $nbHeuresHebdomadaires * 60)) {
                echo "<div class='alert alert-danger'>Vous devez travailler plus pour atteindre votre objectif ! ❌</div>";
            } else {
                echo "<div class='alert alert-warning'>Continuez à travailler pour atteindre votre objectif hebdomadaire ! ⚠️</div>";
            }

            // Affichage des heures supplémentaires
            if ($totalHeuresSup > 0) {
                $salaireSup = $totalHeuresSup * 2000; // 2000 FCFA par heure supplémentaire
                echo "<div class='alert alert-success'>Vous avez effectué $totalHeuresSup heures supplémentaires, soit $salaireSup FCFA ! 💰</div>";
            }

            // Fonctionnalité d'impression
            echo "<button class='btn btn-primary' onclick='window.print()'>Imprimer le rapport 🖨</button>";
        } else {
            echo "<div class='alert alert-warning'>Aucune heure travaillée trouvée pour ce matricule.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Matricule non valide.</div>";
    }
} catch (PDOException$e) {
    echo "<div class='alert alert-danger'>Erreur: " . htmlspecialchars($e->getMessage()) . "</div>";
}
?>