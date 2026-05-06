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
</head>

<body>
  <div class="container mt-5">
    <div class="card shadow-lg border-0">
      <div class="card-header bg-primary text-white text-center">
        <h1>Rapports d'Absence des Stagiaires</h1>
      </div>
      <div class="card-body">
        <!-- Bouton Retour -->
        <a href="ajout_stagiaire.php" class="btn btn-secondary mb-4">
          <i class="bi bi-arrow-left"></i> Retour
        </a>

        <!-- Formulaire -->
        <form action="generer_rapport.php" method="POST">
          <!-- Stagiaire -->
          <div class="mb-4">
            <label for="stagiaire_id" class="form-label">Stagiaire</label>
            <select class="form-control" id="stagiaire_id" name="stagiaire_id" required>
              <?php
              // Connexion à la base de données
              $host = 'localhost';
              $dbname = 'gestion_presence';
              $username = 'root';
              $password = '';

              try {
                $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
              } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
              }

              // Récupérer la liste des stagiaires
              $sql = "SELECT id, nom, prenom FROM stagiaires";
              $stmt = $conn->prepare($sql);
              $stmt->execute();

              while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['id'] . "'>" . $row['nom'] . " " . $row['prenom'] . "</option>";
              }
              ?>
            </select>
          </div>

          <!-- Période -->
          <div class="mb-4">
            <label for="periode" class="form-label">Période</label>
            <select class="form-control" id="periode" name="periode" required>
              <option value="quotidien">Quotidien</option>
              <option value="hebdomadaire">Hebdomadaire</option>
              <option value="mensuel">Mensuel</option>
            </select>
          </div>

          <!-- Bouton Soumettre -->
          <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg w-50 shadow">
              <i class="bi bi-file-earmark-bar-graph"></i> Générer Rapport
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle (JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
