<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapports de Présence des Stagiaires - CAMTEL</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            font-family: 'Arial', sans-serif;
        }

        .container {
            margin-top: 50px;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            color: #333;
        }

        .card-header {
            background: #2575fc;
            color: #fff;
            border-radius: 10px 10px 0 0;
        }

        .form-control {
            border-radius: 10px;
            transition: all 0.3s ease-in-out;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 8px rgba(37, 117, 252, 0.6);
        }

        .btn {
            border-radius: 50px;
            transition: transform 0.2s;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        /* Compact the form and buttons */
        .form-container {
            max-width: 450px;
            margin: 0 auto;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #fff;
        }

        .footer a {
            color: #2575fc;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container form-container">
        <div class="card shadow-lg border-0">
            <div class="card-header text-center">
                <h2>Rapports de Présence des Stagiaires</h2>
            </div>
            <div class="card-body">
                <a href="ajout_stagiaire.php" class="btn btn-secondary mb-4">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
                <form action="generer_rapport.php" method="POST">
                    <div class="mb-4">
                        <label for="stagiaire_id" class="form-label">Stagiaire</label>
                        <select class="form-control" id="stagiaire_id" name="stagiaire_id" required>
                            <?php
                            try {
                                $conn = new PDO("mysql:host=localhost;dbname=gestion_presence", "root", "");
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                $sql = "SELECT id, nom, prenom FROM stagiaires";
                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='" . $row['id'] . "'>" . $row['nom'] . " " . $row['prenom'] . "</option>";
                                }
                            } catch (PDOException $e) {
                                echo "<option disabled>Erreur de connexion</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="periode" class="form-label">Période</label>
                        <select class="form-control" id="periode" name="periode" required>
                            <option value="quotidien">Quotidien</option>
                            <option value="hebdomadaire">Hebdomadaire</option>
                            <option value="mensuel">Mensuel</option>
                        </select>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-lg w-75 shadow">
                            <i class="bi bi-file-earmark-bar-graph"></i> Générer Rapport
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© 2025 CAMTEL. Tous droits réservés. <a href="#">Mentions légales</a></p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
