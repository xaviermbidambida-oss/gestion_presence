<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Enregistrement des Absences et Retards - CAMTEL</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Chakra UI (via CDN for CSS-in-JS) -->
  <script src="https://cdn.jsdelivr.net/npm/@chakra-ui/react@2.6.0/dist/chakra-ui-react.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@chakra-ui/theme-tools@2.6.0/dist/theme-tools.min.js"></script>
</head>

<body>
  <div class="container mt-5">
    <div class="card shadow-lg border-0">
      <div class="card-header bg-primary text-white text-center">
        <h1>Enregistrement des Absences et Retards</h1>
      </div>
      <div class="card-body">
        <!-- Bouton Retour -->
        <a href="ajout_stagiaire.php" class="btn btn-secondary mb-3">
          <i class="bi bi-arrow-left"></i> Retour
        </a>

        <!-- Formulaire -->
        <form action="enregistrer_absence_retard.php" method="POST" enctype="multipart/form-data">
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

              // Récupération des stagiaires
              $sql = "SELECT id, nom, prenom FROM stagiaires";
              $stmt = $conn->prepare($sql);
              $stmt->execute();
              while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='" . $row['id'] . "'>" . $row['nom'] . " " . $row['prenom'] . "</option>";
              }
              ?>
            </select>
          </div>

          <!-- Date -->
          <div class="mb-4">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" required>
          </div>

          <!-- Type -->
          <div class="mb-4">
            <label for="type" class="form-label">Veuillez choisr le type : Absence ou Retard</label>
            <select class="form-control" id="type" name="type" required>
              <option value="absence">Absence</option>
              <option value="retard">Retard</option>
            </select>
          </div>

          <!-- Justification -->
          <div class="mb-3">
            <label for="justification" class="form-label">Justification (PDF)</label>
            <input type="file" class="form-control" id="justification" name="justification" accept=".pdf">
        </div>

          <!-- Bouton Soumettre -->
          <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg w-50 shadow">
              <i class="bi bi-check-circle"></i> Enregistrer
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Bootstrap Bundle (JS) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Icons for Bootstrap -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.js"></script>
</body>

</html>