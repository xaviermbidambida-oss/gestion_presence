<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Demande</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <div class="card-body">
                <h2 class="text-center mb-4">✅ Confirmation des Heures de Travail</h2>
                <p class="text-center">Vos données ont été enregistrées avec succès. Passez une excellente soirée ! 🌟</p>
                
                <div class="form-group">
                    <label for="start-time">Heure de début :</label>
                    <input type="time" id="start-time" class="form-control">
                </div>
                <div class="form-group">
                    <label for="end-time">Heure de fin :</label>
                    <input type="time" id="end-time" class="form-control">
                </div>
                <button id="calculate-hours" class="btn btn-success">Calculer les heures travaillées</button>
                
                <h4 class="text-center mt-4" id="worked-hours"></h4>

                <!-- Section pour les messages d'erreur -->
                <div id="error-message" class="alert alert-danger d-none" role="alert">
                    ❌ Une erreur est survenue lors de l'enregistrement de vos données. Veuillez réessayer.
                </div>

                <div class="text-center mt-4">
                <a href="enregistrer_heures.html" class="btn btn-primary">Retour</a>
                    <a href="#" class="btn btn-secondary">Voir les Détails</a>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        document.getElementById("calculate-hours").addEventListener("click", function() {
            const startTime = document.getElementById("start-time").value;
            const endTime = document.getElementById("end-time").value;

            if (!startTime || !endTime) {
                showError();
                return;
            }

            const start = new Date(`1970-01-01T${startTime}:00`);
            const end = new Date(`1970-01-01T${endTime}:00`);

            let totalHours = (end - start) / (1000 * 60 * 60);
            if (totalHours < 0) {
                totalHours += 24; // Gestion du cas où l'heure de fin est le lendemain
            }

            document.getElementById("worked-hours").innerText = `Heures travaillées : ${totalHours.toFixed(2)} heures`;
        });

        function showError() {
            document.getElementById("error-message").classList.remove("d-none");
        }
    </script>
</body>
</html>