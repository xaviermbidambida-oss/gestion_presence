<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Stagiaires - CAMTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #74ebd5, #acb6e5);
            font-family: 'Arial', sans-serif;
        }
        .container {
            max-width: 800px;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95);
            transition: transform 0.3s ease-in-out;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .btn-custom {
            width: 100%;
            border-radius: 12px;
            transition: background 0.3s ease-in-out, transform 0.2s ease-in-out;
        }
        .btn-custom:hover {
            opacity: 0.85;
            transform: translateY(-3px);
        }
        input, textarea {
            border-radius: 12px;
            transition: box-shadow 0.3s ease-in-out, transform 0.3s;
        }
        input:focus, textarea:focus {
            box-shadow: 0 0 10px rgba(0, 123, 255, 0.6);
            transform: translateY(-1px);
            outline: none;
        }
        label {
            font-weight: bold;
        }
        .form-label {
            color: #495057;
        }
        .form-control {
            border: 1px solid #ddd;
            padding: 12px 15px;
        }
        .form-control:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
        }
        .row {
            margin-bottom: 20px;
        }
        .footer {
            background: rgba(0, 0, 0, 0.1);
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            margin-top: 30px;
        }
        .footer a {
            text-decoration: none;
            color: #007bff;
        }
        .footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card p-4">
        <a href="SAtableau.html" class="btn btn-secondary mb-3">Retour</a>
        <h2 class="text-center mb-4">Gestion des Stagiaires - CAMTEL</h2>
        <form action="enregistrer_stagiaire.php" method="POST" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>
                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="date_naissance" class="form-label">Date de naissance</label>
                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" required>
                </div>
                <div class="col-md-6">
                    <label for="adresse" class="form-label">Adresse</label>
                    <input type="text" class="form-control" id="adresse" name="adresse">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="telephone" class="form-label">Téléphone</label>
                    <input type="number" class="form-control" id="telephone" name="telephone" required>
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="etablissement" class="form-label">Établissement</label>
                    <input type="text" class="form-control" id="etablissement" name="etablissement">
                </div>
                <div class="col-md-6">
                    <label for="filiere" class="form-label">Filière / Spécialisation</label>
                    <input type="text" class="form-control" id="filiere" name="filiere">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="niveau_etudes" class="form-label">Niveau d'études</label>
                    <input type="text" class="form-control" id="niveau_etudes" name="niveau_etudes">
                </div>
                <div class="col-md-6">
                    <label for="departement" class="form-label">Département d'affectation</label>
                    <input type="text" class="form-control" id="departement" name="departement">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="tuteur" class="form-label">Nom du tuteur</label>
                    <input type="text" class="form-control" id="tuteur" name="tuteur">
                </div>
                <div class="col-md-6">
                    <label for="date_debut" class="form-label">Date de début de stage</label>
                    <input type="date" class="form-control" id="date_debut" name="date_debut" required>
                </div>
            </div>

            <div class="row">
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

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-custom">Enregistrer</button>
                <a href="afficher_stagiaire.php" class="btn btn-info btn-custom">Afficher Stagiaires</a>
                <a href="ajout_absence.php" class="btn btn-warning btn-custom">Ajouter Absence</a>
                <a href="rapports_presence.php" class="btn btn-success btn-custom">Rapports d'Absence</a>
            </div>
        </form>
    </div>
</div>

<div class="footer">
    <p>© 2025 CAMTEL. Tous droits réservés. <a href="#">Mentions légales</a></p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
