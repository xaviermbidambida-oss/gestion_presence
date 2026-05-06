<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stagiaires - CAMTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
   <a href="SAtableau.html" class="btn btn-secondary">Retour</a>
    <h2 class="text-center mb-4">Gestion des Stagiaires - CAMTEL</h2>
    <form action="enregistrer_stagiaire.php" method="POST" enctype="multipart/form-data">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" class="form-control" id="nom" name="nom" required>
            </div>
            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" class="form-control" id="prenom" name="prenom" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="date_naissance" class="form-label">Date de naissance</label>
                <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
            </div>
            <div class="col-md-6">
                <label for="adresse" class="form-label">Adresse</label>
                <input type="text" class="form-control" id="adresse" name="adresse">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="telephone" class="form-label">Téléphone</label>
                <input type="number" class="form-control" id="telephone" name="telephone" required>
            </div>
            <div class="col-md-6">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="etablissement" class="form-label">Établissement</label>
                <input type="text" class="form-control" id="etablissement" name="etablissement">
            </div>
            <div class="col-md-6">
                <label for="filiere" class="form-label">Filière / Spécialisation</label>
                <input type="text" class="form-control" id="filiere" name="filiere">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="niveau_etudes" class="form-label">Niveau d'études</label>
                <input type="text" class="form-control" id="niveau_etudes" name="niveau_etudes">
            </div>
            <div class="col-md-6">
                <label for="departement" class="form-label">Département d'affectation</label>
                <input type="text" class="form-control" id="departement" name="departement">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="tuteur" class="form-label">Nom du tuteur</label>
                <input type="text" class="form-control" id="tuteur" name="tuteur">
            </div>
            <div class="col-md-6">
                <label for="date_debut" class="form-label">Date de début de stage</label>
                <input type="date" class="form-control" id="date_debut" name="date_debut" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="date_fin" class="form-label">Date de fin de stage</label>
                <input type="date" class="form-control" id="date_fin" name="date_fin" required>
            </div>
            <div class="col-md-6">
                <label for="objet_stage" class="form-label">Objet du stage</label>
                <textarea class="form-control" id="objet_stage" name="objet_stage"></textarea>
            </div>
        </div>
        <div class="mb-3">
            <label for="convention_stage" class="form-label">Convention de stage (PDF)</label>
            <input type="file" class="form-control" id="convention_stage" name="convention_stage" accept=".pdf">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="afficher_stagiaire.php" class="btn btn-info">Afficher Stagiaires</a>
        <a href="ajout_absence.php" class="btn btn-warning">Ajouter Absence</a>
        <a href="rapports_presence.php" class="btn btn-success">Rapports d'Absence </a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
