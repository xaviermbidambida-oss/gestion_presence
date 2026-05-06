<?php
// Paramètres de connexion à la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    die();
}

// Fonction pour calculer la durée du congé
function calculer_duree_conge($date_debut, $date_fin) {
    $debut = new DateTime($date_debut);
    $fin = new DateTime($date_fin);
    $interval = $debut->diff($fin);
    return $interval->days + 1; // Inclure la date de début
}

// Traitement des données du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $matricule = $_POST["matricule"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $type_conge = $_POST["type_conge"];
    $objet = $_POST["objet"];
    $date_demande = $_POST["date_demande"];
    $date_debut = $_POST["date_debut"];
    $date_fin = $_POST["date_fin"];
    $email = $_POST["email"];

    // Calcul de la durée du congé
    $duree_conge = calculer_duree_conge($date_debut, $date_fin);

    // Insertion des données dans la base de données
    $sql = "INSERT INTO demandes_conges (matricule, nom, prenom, date_debut, date_fin, type_conge, objet, statut, duree_conge, date_demande, email) 
            VALUES (:matricule, :nom, :prenom, :date_debut, :date_fin, :type_conge, :objet, 'en attente', :duree_conge, :date_demande, :email)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':matricule', $matricule);
    $stmt->bindParam(':nom', $nom);
    $stmt->bindParam(':prenom', $prenom);
    $stmt->bindParam(':date_debut', $date_debut);
    $stmt->bindParam(':date_fin', $date_fin);
    $stmt->bindParam(':type_conge', $type_conge);
    $stmt->bindParam(':objet', $objet);
    $stmt->bindParam(':duree_conge', $duree_conge);
    $stmt->bindParam(':date_demande', $date_demande);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    // Redirection vers la page de confirmation
    header("Location: confirmation.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demande de congé</title>    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        .countdown {
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Demande de Congé</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back">Retour</a><br>
        <div class="alert alert-info" role="alert">
            Veuillez remplir le formulaire ci-dessous pour soumettre votre demande de congé.
        </div>
        <form method="POST" action="">
            <div class="form-group">
                <label for="matricule">Matricule:</label>
                <input type="text" class="form-control" id="matricule" name="matricule" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="nom">Nom:</label>
                <input type="text" class="form-control" id="nom" name="nom" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="prenom">Prénom:</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="email">Adresse email:</label>
                <input type="email" class="form-control" id="email" name="email" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="type_conge">Type de congé:</label>
                <select class="form-control" id="type_conge" name="type_conge" required autocomplete="off">
                    <option value="conge_paye">Congé payé</option>
                    <option value="conge_maladie">Congé maladie</option>
                    <option value="conge_sans_solde">Congé sans solde</option>
                    <option value="conge_exceptionnel">Congé exceptionnel</option>
                </select>
            </div>
            <div class="form-group">
                <label for="objet">Objet de la demande:</label>
                <textarea class="form-control" id="objet" name="objet" rows="3" required autocomplete="off"></textarea>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="date_demande">Date de la demande:</label>
                    <input type="date" class="form-control" id="date_demande" name="date_demande" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="date_debut">Date de début:</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" required onchange="calculerDureeConge()">
                </div>
            </div>
            <div class="form-group">
                <label for="date_fin">Date de fin:</label>
                <input type="date" class="form-control" id="date_fin" name="date_fin" required onchange="calculerDureeConge()">
            </div>
            <div class="form-group">
                <label for="duree_conge">Durée du congé (jours):</label>
                <input type="text" class="form-control" id="duree_conge" name="duree_conge" readonly>
            </div>
            <div class="form-group">
                <label for="compte_a_rebours">Compte à rebours :</label>
                <p id="compte_a_rebours" class="countdown"></p>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Soumettre</button>
        </form>
        <footer class="text-center mt-4">
            <p class="text-muted">© 2024 - Tous les droits réservés. CAMTEL</p>
        </footer>
    </div>
    <script>
        function calculerDureeConge() {
  var dateDebut = new Date(document.getElementById('date_debut').value);
  var dateFin = new Date(document.getElementById('date_fin').value);
  
  if (dateDebut && dateFin) {
    var timeDiff = Math.abs(dateFin - dateDebut);
    var duree = Math.ceil(timeDiff / (1000 * 3600 * 24)); // Convert ms to days
    document.getElementById('duree_conge').value = duree; // Display days
    
    // Start countdown if applicable
    startCountdown(dateDebut);
  }
}

function startCountdown(dateDebut) {
  var countdownElement = document.getElementById('compte_a_rebours');
  
  var x = setInterval(function() {
    var now = new Date().getTime();
    var distance = dateDebut - now;
    
    if (distance < 0) {
      clearInterval(x);
      countdownElement.innerHTML = "Départ! 🎉";
      return;
    }
    
    var days = Math.floor(distance / (1000 * 60 * 60 * 24));
    var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    
    countdownElement.innerHTML = days + "j " + hours + "h " + minutes + "m restants";
  }, 1000);
}

                </div>
      <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <div class="form-group">
          <label for="matricule">Matricule:</label>
          <input type="text" class="form-control" id="matricule" name="matricule" required>
        </div>
        
        <div class="form-group">
          <label for="nom">Nom:</label>
          <input type="text" class="form-control" id="nom" name="nom" required>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom:</label>
          <input type="text" class="form-control" id="prenom" name="prenom" required>
        </div>

        <div class="form-group">
          <label for="type_conge">Type de congé:</label>
          <select class="form-control" id="type_conge" name="type_conge" required>
            <option value="">Sélectionner...</option>
            <option value="annuel">Congé Annuel</option>
            <option value="maladie">Congé Maladie</option>
            <option value="sans solde">Congé Sans Solde</option>
            <option value="parental">Congé Parental</option>
          </select>
        </div>

        <div class="form-group">
          <label for="objet">Objet:</label>
          <textarea class="form-control" id="objet" name="objet" rows="3" required></textarea>
        </div>

        <div class="form-group">
          <label for="date_demande">Date de demande:</label>
          <input type="date" class="form-control" id="date_demande" name="date_demande" required>
        </div>

        <div class="form-group">
          <label for="date_debut">Date de début:</label>
          <input type="date" class="form-control" id="date_debut" name="date_debut" required>
        </div>

        <div class="form-group">
          <label for="date_fin">Date de fin:</label>
          <input type="date" class="form-control" id="date_fin" name="date_fin" required>
        </div>

        <div class="form-group">
          <label for="email">Email:</label>
          <input type="email" class="form-control" id="email" name="email" required>
        </div>

        <button type="submit" class="btn btn-success">Soumettre la demande</button>
      </form>
    </div>
  </body>
</html>

