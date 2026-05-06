<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pointage des Stagiaires</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Pointage des Stagiaires</h2>
        <form method="POST" action="enregistrer_pointage.php">
            <div class="form-group">
                <label for="stagiaire_id">Stagiaire :</label>
                <select class="form-control" id="stagiaire_id" name="stagiaire_id" required>
                    <?php
                    // Connexion à la base de données
                    $conn = new PDO("mysql:host=localhost;dbname=gestion_presence", "root", "");
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Récupération des stagiaires
                    $sql = "SELECT id, nom, prenom FROM stagiaires";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute();
                    $stagiaires = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    foreach ($stagiaires as $stagiaire) {
                        echo "<option value=\"{$stagiaire['id']}\">{$stagiaire['nom']} {$stagiaire['prenom']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="type_pointage">Type de Pointage :</label>
                <select class="form-control" id="type_pointage" name="type_pointage" required>
                    <option value="entrée">Entrée</option>
                    <option value="sortie">Sortie</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Enregistrer le Pointage</button>
        </form>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
