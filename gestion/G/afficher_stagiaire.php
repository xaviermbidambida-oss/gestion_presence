<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Stagiaires - CAMTEL</title>
    <!-- CSS des différents frameworks -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/antd/4.16.13/antd.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/chakra-ui/1.6.6/chakra.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.6.3/foundation.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.4.1/semantic.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/uikit/3.6.16/css/uikit.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f7fa;
        }
        .container {
            margin-top: 50px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-back {
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 30px;
            color: #007bff;
        }
        .form-label {
            font-weight: bold;
        }
        .form-control, .btn-primary {
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .no-print {
            display: none;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="d-flex justify-content-between mb-4">
        <a href="ajout_stagiaire.php" class="btn btn-secondary btn-back uk-button uk-button-default">
            <i class="glyphicon glyphicon-arrow-left"></i> Retour
        </a>
    
    </div>
    <h2 class="text-center">Liste des Stagiaires</h2>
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

            $sql = "SELECT * FROM stagiaires";
            $stmt = $conn->prepare($sql);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>" . $row['id'] . "</td>
                        <td>" . $row['nom'] . "</td>
                        <td>" . $row['prenom'] . "</td>
                        <td>" . $row['date_naissance'] . "</td>
                        <td>" . $row['adresse'] . "</td>
                        <td>" . $row['telephone'] . "</td>
                        <td>" . $row['email'] . "</td>
                        <td>" . $row['etablissement'] . "</td>
                        <td>" . $row['filiere'] . "</td>
                        <td>" . $row['niveau_etudes'] . "</td>
                        <td>" . $row['departement'] . "</td>
                        <td>" . $row['tuteur'] . "</td>
                        <td>" . $row['date_debut'] . "</td>
                        <td>" . $row['date_fin'] . "</td>
                        <td>" . $row['objet_stage'] . "</td>
                        <td><a href='" . $row['convention_stage'] . "' class='btn btn-info btn-sm'>Télécharger</a></td>
                        <td>
                            <a href='modifier_stagiaire.php?id=" . $row['id'] . "' class='btn btn-primary btn-sm'>Modifier</a>
                            <a href='supprimer_stagiaire.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm'>Supprimer</a>
                        </td>
                    </tr>";
            }
            ?>
        </tbody>
    </table>
</div>
<!-- JavaScript des différents frameworks -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/antd/4.16.13/antd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/chakra-ui/1.6.6/chakra.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/foundation/6.6.3/foundation.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/semantic-ui/2.4.1/semantic.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/uikit/3.6.16/uikit.min.js"></script>
</body>
</html>
