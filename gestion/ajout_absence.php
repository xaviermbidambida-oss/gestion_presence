<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement des Absences et Retards - CAMTEL</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            font-family: 'Arial', sans-serif;
        }

        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            background-color: #fff;
        }

        .form-control {
            border-radius: 10px;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #2575fc;
            box-shadow: 0 0 10px rgba(37, 117, 252, 0.5);
        }

        .btn {
            border-radius: 10px;
            transition: 0.3s;
            padding: 12px 20px;
            font-size: 16px;
        }

        .btn:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }

        .card-header {
            background-color: #2575fc;
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .btn-back {
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .text-center {
            margin-top: 20px;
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

        /* Reducing the form width */
        .form-container {
            max-width: 400px;
            margin: 0 auto;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <div class="card p-4 form-container">
            <div class="card-header text-center">
                <h2>Enregistrement des Absences et Retards</h2>
            </div>
            <div class="card-body">
                <a href="ajout_stagiaire.php" class="btn btn-secondary mb-3 btn-back">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
                <form action="enregistrer_absence_retard.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
                    <div class="mb-3">
                        <label for="stagiaire_id" class="form-label">Stagiaire</label>
                        <select class="form-control" id="stagiaire_id" name="stagiaire_id" required>
                            <option value="">Sélectionnez un stagiaire</option>
                            <?php
                            try {
                                $conn = new PDO("mysql:host=localhost;dbname=gestion_presence", "root", "");
                                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                                $stmt = $conn->prepare("SELECT id, nom, prenom FROM stagiaires");
                                $stmt->execute();
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['nom']) . " " . htmlspecialchars($row['prenom']) . "</option>";
                                }
                            } catch (PDOException $e) {
                                echo "<option disabled>Erreur de connexion à la base de données</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="mb-3">
                        <label for="type" class="form-label">Type d'absence</label>
                        <select class="form-control" id="type" name="type" required>
                            <option value="">Sélectionnez un type</option>
                            <option value="absence">Absence</option>
                            <option value="retard">Retard</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="justification" class="form-label">Justification (PDF)</label>
                        <input type="file" class="form-control" id="justification" name="justification" accept=".pdf">
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>© 2025 CAMTEL. Tous droits réservés. <a href="#">Mentions légales</a></p>
    </div>

    <script>
        function validateForm() {
            let stagiaire = document.getElementById("stagiaire_id").value;
            let date = document.getElementById("date").value;
            let type = document.getElementById("type").value;
            if (!stagiaire || !date || !type) {
                alert("Veuillez remplir tous les champs obligatoires.");
                return false;
            }
            return true;
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
