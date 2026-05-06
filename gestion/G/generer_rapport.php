<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion de Présence</title>
    <!-- Lien vers Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #343a40;
        }
        table {
            margin-top: 20px;
        }
        .no-print {
            display: none;
        }
    </style>
</head>
<body>

<div class="container">
   <!-- Bouton Retour -->
   <a href="rapports_presence.php" class="btn btn-secondary mb-4">
          <i class="bi bi-arrow-left"></i> Retour
        </a>
   
    </form>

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

    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['stagiaire_id']) && isset($_POST['periode'])) {
        $stagiaire_id = $_POST['stagiaire_id'];
        $periode = $_POST['periode'];

        // Déterminer l'intervalle de date en fonction de la période sélectionnée
        $date_clause = "";
        switch ($periode) {
            case 'quotidien':
                $date_clause = "AND DATE(date) = CURDATE()";
                break;
            case 'hebdomadaire':
                $date_clause = "AND WEEK(date) = WEEK(CURDATE()) AND YEAR(date) = YEAR(CURDATE())";
                break;
            case 'mensuel':
                $date_clause = "AND MONTH(date) = MONTH(CURDATE()) AND YEAR(date) = YEAR(CURDATE())";
                break;
        }

        // Construire dynamiquement la requête SQL avec l'intervalle approprié
        $sql = "SELECT s.nom, s.prenom, a.date, a.type, a.justification 
                FROM absences_retards a
                JOIN stagiaires s ON a.stagiaire_id = s.id
                WHERE a.stagiaire_id = :stagiaire_id 
                $date_clause
                ORDER BY a.date";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':stagiaire_id', $stagiaire_id);
        $stmt->execute();

        // Récupérer les informations du stagiaire pour afficher son nom
        $sql_stagiaire = "SELECT nom, prenom FROM stagiaires WHERE id = :stagiaire_id";
        $stmt_stagiaire = $conn->prepare($sql_stagiaire);
        $stmt_stagiaire->bindParam(':stagiaire_id', $stagiaire_id);
        $stmt_stagiaire->execute();
        $stagiaire = $stmt_stagiaire->fetch(PDO::FETCH_ASSOC);

        if ($stagiaire) {
            echo "<h3 class='text-center mt-4'>Rapport de Présence pour le Stagiaire : " . htmlspecialchars($stagiaire['nom']) . " " . htmlspecialchars($stagiaire['prenom']) . " (ID : " . htmlspecialchars($stagiaire_id) . ")</h3>";
            echo "<table class='table table-bordered'>";
            echo "<thead><tr><th>Date</th><th>Type</th><th>Justification</th></tr></thead><tbody>";

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['date']) . "</td>
                        <td>" . htmlspecialchars($row['type']) . "</td>
                        <td><a href='" . htmlspecialchars($row['justification']) . "' class='btn btn-link'>Télécharger</a></td>
                      </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-danger'>Aucun stagiaire trouvé avec l'ID : " . htmlspecialchars($stagiaire_id) . "</div>";
        }
    }
    ?>
    <div class="text-center mt-4">
        <button onclick="window.print()" class="btn btn-success no-print">Imprimer Liste</button>
    </div>
</div>

<!-- Lien vers Bootstrap JS et jQuery -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
