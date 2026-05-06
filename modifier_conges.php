<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Demande de Congé</title>    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    
    <div class="container mt-5">
        <h2 class="text-center mb-4">Modifier Demande de Congé</h2>             
        <a href="listeDC.php" class="btn btn-primary btn-back">Retour</a><br>
        
        <?php
        // Configuration de la connexion PDO
        $dsn = "mysql:host=localhost;dbname=gestion_presence";
        $username = "root";
        $password = "";

        try {
            // Connexion à la base de données
            $db = new PDO($dsn, $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["id"])) {
                $id = $_GET["id"];

                // Requête SQL pour récupérer les informations de la demande de congé
                $sql = "SELECT * FROM demandes_conges WHERE id = :id";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->execute();

                $demande = $stmt->fetch(PDO::FETCH_ASSOC);

                if ($demande) {
                    ?>
                    <form method="post" action="modifier_conges.php">
                        <input type="hidden" name="id" value="<?php echo $demande["id"]; ?>">
                        <div class="form-group">
                            <label for="matricule">Matricule:</label>
                            <input type="text" class="form-control" id="matricule" name="matricule" value="<?php echo $demande["matricule"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="nom">Nom:</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="<?php echo $demande["nom"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="prenom">Prénom:</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" value="<?php echo $demande["prenom"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Adresse email:</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo $demande["email"]; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="type_conge">Type de congé:</label>
                            <select class="form-control" id="type_conge" name="type_conge" required>
                                <option value="conge_paye" <?php if ($demande["type_conge"] == "conge_paye") echo "selected"; ?>>Congé payé</option>
                                <option value="conge_maladie" <?php if ($demande["type_conge"] == "conge_maladie") echo "selected"; ?>>Congé maladie</option>
                                <option value="conge_sans_solde" <?php if ($demande["type_conge"] == "conge_sans_solde") echo "selected"; ?>>Congé sans solde</option>
                                <option value="conge_exceptionnel" <?php if ($demande["type_conge"] == "conge_exceptionnel") echo "selected"; ?>>Congé exceptionnel</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="objet">Objet de la demande:</label>
                            <textarea class="form-control" id="objet" name="objet" rows="3" required><?php echo $demande["objet"]; ?></textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="date_demande">Date de la demande:</label>
                                <input type="date" class="form-control" id="date_demande" name="date_demande" value="<?php echo $demande["date_demande"]; ?>" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date_debut">Date de début:</label>
                                <input type="date" class="form-control" id="date_debut" name="date_debut" value="<?php echo $demande["date_debut"]; ?>" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="date_fin">Date de fin:</label>
                            <input type="date" class="form-control" id="date_fin" name="date_fin" value="<?php echo $demande["date_fin"]; ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Sauvegarder</button>
                        <a href="listeDC.php" class="btn btn-secondary">Annuler</a>
                    </form>
                    <?php
                } else {
                    echo "<p class='text-danger'>Demande non trouvée.</p>";
                }
            } elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {
                $id = $_POST["id"];
                $matricule = $_POST["matricule"];
                $nom = $_POST["nom"];
                $prenom = $_POST["prenom"];
                $email = $_POST["email"];
                $type_conge = $_POST["type_conge"];
                $objet = $_POST["objet"];
                $date_demande = $_POST["date_demande"];
                $date_debut = $_POST["date_debut"];
                $date_fin = $_POST["date_fin"];

                // Requête SQL pour mettre à jour les informations de la demande de congé
                $sql = "UPDATE demandes_conges SET matricule = :matricule, nom = :nom, prenom = :prenom, email = :email, type_conge = :type_conge, objet = :objet, date_demande = :date_demande, date_debut = :date_debut, date_fin = :date_fin WHERE id = :id";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':id', $id, PDO::PARAM_INT);
                $stmt->bindParam(':matricule', $matricule, PDO::PARAM_STR);
                $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
                $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
                $stmt->bindParam(':email', $email, PDO::PARAM_STR);
                $stmt->bindParam(':type_conge', $type_conge, PDO::PARAM_STR);
                $stmt->bindParam(':objet', $objet, PDO::PARAM_STR);
                $stmt->bindParam(':date_demande', $date_demande, PDO::PARAM_STR);
                $stmt->bindParam(':date_debut', $date_debut, PDO::PARAM_STR);
                $stmt->bindParam(':date_fin', $date_fin, PDO::PARAM_STR);
                $stmt->execute();

                echo "<p class='text-success'>Demande mise à jour avec succès.</p>";
                
            }
        } catch(PDOException $e) {
            echo "Erreur de connexion : " . $e->getMessage();
        }
        ?>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
