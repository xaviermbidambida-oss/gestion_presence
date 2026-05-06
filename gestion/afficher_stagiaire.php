<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Stagiaires - CAMTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: #fff;
            font-family: 'Arial', sans-serif;
        }

        .container {
            margin-top: 50px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            color: #333;
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2575fc;
            font-weight: bold;
        }

        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }

        .btn-back, .btn-print {
            margin-bottom: 20px;
        }

        .btn {
            margin-right: 5px;
            border-radius: 10px;
            font-size: 14px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        .error-message {
            color: red;
            font-weight: bold;
            display: none;
            text-align: center;
            background-color: #f8d7da;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .table th, .table td {
            vertical-align: middle;
            text-align: center;
        }

        .table th {
            background-color: #2575fc;
            color: white;
        }

        .table td a {
            margin-right: 5px;
        }

        .table td a:hover {
            transform: scale(1.05);
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 14px;
            color: #555;
        }

        .footer a {
            text-decoration: none;
            color: #2575fc;
        }

        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <a href="ajout_stagiaire.php" class="btn btn-secondary btn-back">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
        <button class="btn btn-success btn-print" onclick="window.print()">Imprimer la Liste</button>
    </div>

    <h2>Liste des Stagiaires</h2>

    <!-- Message d'erreur -->
    <div id="error-message" class="error-message">Aucun stagiaire trouvé.</div>

    <!-- Table des stagiaires -->
    <table class="table table-hover table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de Naissance</th>
                <th>Adresse</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Établissement</th>
                <th>Filière</th>
                <th>Niveau d'études</th>
                <th>Département</th>
                <th>Tuteur</th>
                <th>Date de Début</th>
                <th>Date de Fin</th>
                <th>Objet de Stage</th>
                <th>Convention</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Connexion à la base de données
            $host = 'localhost';
            $dbname = 'gestion_presence';
            $username = 'root';
            $password = '';

            try {
                $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch(PDOException $e) {
                echo "<script>document.getElementById('error-message').style.display = 'block';</script>";
            }

            // Récupération des stagiaires
            $sql = "SELECT * FROM stagiaires";
            $stmt = $conn->prepare($sql);
            $stmt->execute();

            if ($stmt->rowCount() == 0) {
                echo "<script>document.getElementById('error-message').style.display = 'block';</script>";
            }

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nom']}</td>
                        <td>{$row['prenom']}</td>
                        <td>{$row['date_naissance']}</td>
                        <td>{$row['adresse']}</td>
                        <td>{$row['telephone']}</td>
                        <td>{$row['email']}</td>
                        <td>{$row['etablissement']}</td>
                        <td>{$row['filiere']}</td>
                        <td>{$row['niveau_etudes']}</td>
                        <td>{$row['departement']}</td>
                        <td>{$row['tuteur']}</td>
                        <td>{$row['date_debut']}</td>
                        <td>{$row['date_fin']}</td>
                        <td>{$row['objet_stage']}</td>
                        <td><a href='{$row['convention_stage']}' class='btn btn-info btn-sm'>Télécharger</a></td>
                        <td>
                            <a href='modifier_stagiaire.php?id={$row['id']}' class='btn btn-primary btn-sm'>Modifier</a>
                            <a href='supprimer_stagiaire.php?id={$row['id']}' class='btn btn-danger btn-sm'>Supprimer</a>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<div class="footer">
    <p>© 2025 CAMTEL. Tous droits réservés. <a href="#">Mentions légales</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
