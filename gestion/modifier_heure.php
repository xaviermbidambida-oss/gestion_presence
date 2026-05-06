<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Heure Travaillée</title>    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Arial', sans-serif;
        }
        .container {
            background-color: #fff;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-top: 40px;
        }
        h2 {
            font-size: 32px;
            font-weight: bold;
            color: #007bff;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-back {
            font-size: 16px;
            margin-bottom: 20px;
            text-decoration: none;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px;
            font-size: 16px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
        .btn-warning {
            background-color: #ffca2c;
            border-color: #ffca2c;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }
        .btn-back {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }
        .btn-back:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }
        .alert {
            margin-top: 20px;
            font-size: 16px;
        }
        .alert-success {
            background-color: #28a745;
            color: white;
        }
        .alert-danger {
            background-color: #dc3545;
            color: white;
        }
    </style>
    <script>
        function calculerTotalHeures() {
            const heureDebut = document.getElementById('heure_debut').value;
            const heureFin = document.getElementById('heure_fin').value;
            const dureePause = document.getElementById('duree_pause').value;
            const dureeDeplacement = document.getElementById('duree_deplacement').value;

            if (heureDebut && heureFin) {
                const [hDebut, mDebut] = heureDebut.split(':').map(Number);
                const [hFin, mFin] = heureFin.split(':').map(Number);

                const debut = new Date(0, 0, 0, hDebut, mDebut, 0);
                const fin = new Date(0, 0, 0, hFin, mFin, 0);
                const diff = (fin - debut) / 1000 / 60; // Différence en minutes

                const [hPause, mPause] = dureePause.split(':').map(Number);
                const [hDeplacement, mDeplacement] = dureeDeplacement.split(':').map(Number);
                
                const totalPause = hPause * 60 + mPause;
                const totalDeplacement = hDeplacement * 60 + mDeplacement;

                const totalMinutes = diff - totalPause - totalDeplacement;
                const heures = Math.floor(totalMinutes / 60);
                const minutes = totalMinutes % 60;

                document.getElementById('total_heures').value = `${heures}:${minutes < 10 ? '0' : ''}${minutes}`;
            }
        }
    </script>
</head>
<body>

    <div class="container">
        <h2>Modifier Heure Travaillée</h2>
        <a href="listeHT.php" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> Retour
        </a><br>

        <?php
        // Configuration de la connexion à la base de données
        $host = "localhost";
        $dbname = "gestion_presence";
        $username = "root";
        $password = "";

        try {
            // Connexion à la base de données
            $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["id"])) {
                $id = $_GET["id"];

                // Requête SQL pour récupérer les informations des heures travaillées
                $sql = "SELECT * FROM heures_travaillees WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                $heure = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($heure) {
                    ?>
                    <form method="post" action="mise_a_jour.php">
                        <input type="hidden" name="id" value="<?php echo $heure["id"]; ?>">
                        
                        <div class="form-group">
                            <label for="matricule">Matricule:</label>
                            <input type="text" class="form-control" id="matricule" name="matricule" value="<?php echo $heure["matricule"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="nom">Nom:</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $heure["nom"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="date">Date:</label>
                            <input type="date" class="form-control" id="date" name="date" value="<?php echo $heure["date"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="heure_debut">Heure Début:</label>
                            <input type="time" class="form-control" id="heure_debut" name="heure_debut" value="<?php echo $heure["heure_debut"]; ?>" required onchange="calculerTotalHeures()">
                        </div>
                        <div class="form-group">
                            <label for="heure_fin">Heure Fin:</label>
                            <input type="time" class="form-control" id="heure_fin" name="heure_fin" value="<?php echo $heure["heure_fin"]; ?>" required onchange="calculerTotalHeures()">
                        </div>
                        <div class="form-group">
                            <label for="duree_pause">Durée Pause (hh:mm):</label>
                            <input type="text" class="form-control" id="duree_pause" name="duree_pause" value="<?php echo $heure["duree_pause"]; ?>" required onchange="calculerTotalHeures()">
                        </div>
                        <div class="form-group">
                            <label for="duree_deplacement">Durée Déplacement (hh:mm):</label>
                            <input type="text" class="form-control" id="duree_deplacement" name="duree_deplacement" value="<?php echo $heure["duree_deplacement"]; ?>" required onchange="calculerTotalHeures()">
                        </div>
                        <div class="form-group">
                            <label for="total_heures">Total Heures:</label>
                            <input type="text" class="form-control" id="total_heures" name="total_heures" value="<?php echo $heure["total_heures"]; ?>" readonly>
                        </div>
                        <button type="submit" class="btn btn-primary">Sauvegarder</button>
                    </form>
                    <?php
                } else {
                    echo "<p class='alert alert-danger'>Heure non trouvée.</p>";
                }
            } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
                $id = $_POST["id"];
                $matricule = $_POST["matricule"];
                $nom = $_POST["nom"];
                $date = $_POST["date"];
                $heure_debut = $_POST["heure_debut"];
                $heure_fin = $_POST["heure_fin"];
                $duree_pause = $_POST["duree_pause"];
                $duree_deplacement = $_POST["duree_deplacement"];
                $total_heures = $_POST["total_heures"];

                // Requête SQL pour mettre à jour les informations des heures travaillées
                $sql = "UPDATE heures_travaillees SET matricule = :matricule, nom = :nom, date = :date, heure_debut = :heure_debut, heure_fin = :heure_fin, duree_pause = :duree_pause, duree_deplacement = :duree_deplacement, total_heures = :total_heures WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->bindParam(':matricule', $matricule, PDO::PARAM_STR);
                $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
                $stmt->bindParam(':date', $date, PDO::PARAM_STR);
                $stmt->bindParam(':heure_debut', $heure_debut, PDO::PARAM_STR);
                $stmt->bindParam(':heure_fin', $heure_fin, PDO::PARAM_STR);
                $stmt->bindParam(':duree_pause', $duree_pause, PDO::PARAM_STR);
                $stmt->bindParam(':duree_deplacement', $duree_deplacement, PDO::PARAM_STR);
                $stmt->bindParam(':total_heures', $total_heures, PDO::PARAM_STR);
                $stmt->execute();

                echo "<p class='alert alert-success'>Heure mise à jour avec succès.</p>";
                echo "<a href='listeHT.php' class='btn btn-primary'>Retour à la liste</a>";
            }
        } catch(PDOException $e) {
            echo "<p class='alert alert-danger'>Erreur de connexion : " . $e->getMessage() . "</p>";
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
