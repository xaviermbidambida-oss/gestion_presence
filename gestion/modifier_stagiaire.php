<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Stagiaire - CAMTEL</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .container {
            margin-top: 50px;
        }
        .btn-back {
            margin-bottom: 20px;
        }
        h2 {
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-label {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <a href="afficher_stagiaire.php" class="btn btn-secondary btn-back">
                <span class="glyphicon glyphicon-arrow-left"></span> Retour
            </a>
            <h2 class="text-center">Modifier Stagiaire</h2>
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

            if (isset($_GET['id'])) {
                $id = $_GET['id'];

                $sql = "SELECT * FROM stagiaires WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':id', $id);
                $stmt->execute();
                $stagiaire = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($stagiaire) {
                    ?>
                    <form action="mettre_a_jour_stagiaire.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id" value="<?php echo $stagiaire['id']; ?>">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="nom" class="form-label">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $stagiaire['nom']; ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo $stagiaire['prenom']; ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="date_naissance" class="form-label">Date de naissance</label>
                                <input type="date" class="form-control" id="date_naissance" name="date_naissance" value="<?php echo $stagiaire['date_naissance']; ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="adresse" class="form-label">Adresse</label>
                                <input type="text" class="form-control" id="adresse" name="adresse" value="<?php echo $stagiaire['adresse']; ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="telephone" class="form-label">Téléphone</label>
                                <input type="number" class="form-control" id="telephone" name="telephone" value="<?php echo $stagiaire['telephone']; ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="email" class="form-label">E-mail</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo $stagiaire['email']; ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="etablissement" class="form-label">Établissement</label>
                                <input type="text" class="form-control" id="etablissement" name="etablissement" value="<?php echo $stagiaire['etablissement']; ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="filiere" class="form-label">Filière / Spécialisation</label>
                                <input type="text" class="form-control" id="filiere" name="filiere" value="<?php echo $stagiaire['filiere']; ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="niveau_etudes" class="form-label">Niveau d'études</label>
                                <input type="text" class="form-control" id="niveau_etudes" name="niveau_etudes" value="<?php echo $stagiaire['niveau_etudes']; ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="departement" class="form-label">Département d'affectation</label>
                                <input type="text" class="form-control" id="departement" name="departement" value="<?php echo $stagiaire['departement']; ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="tuteur" class="form-label">Nom du tuteur</label>
                                <input type="text" class="form-control" id="tuteur" name="tuteur" value="<?php echo $stagiaire['tuteur']; ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="date_debut" class="form-label">Date de début de stage</label>
                                <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?php echo $stagiaire['date_debut']; ?>" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="date_fin" class="form-label">Date de fin de stage</label>
                                <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?php echo $stagiaire['date_fin']; ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="objet_stage" class="form-label">Objet du stage</label>
                                <textarea class="form-control" id="objet_stage" name="objet_stage"><?php echo $stagiaire['objet_stage']; ?></textarea>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="convention_stage" class="form-label">Convention de stage (PDF)</label>
                            <input type="file" class="form-control" id="convention_stage" name="convention_stage" accept=".pdf">
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                        </div>
                    </form>
                    <?php
                } else {
                    echo "<div class='alert alert-danger'>Stagiaire non trouvé.</div>";
                }
            }
            ?>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</body>
</html>
