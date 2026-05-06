<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de Demande</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(135deg, #6cb2eb, #007bff);
            font-family: 'Poppins', sans-serif;
            color: #fff;
            animation: fadeIn 1s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            padding: 20px;
            animation: slideUp 0.8s ease-in-out;
        }
        @keyframes slideUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .btn {
            border-radius: 25px;
            transition: transform 0.2s, background-color 0.3s;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
        }
        .form-control {
            border-radius: 25px;
            transition: 0.3s;
            border: 2px solid transparent;
            background-color: rgba(255, 255, 255, 0.3);
            color: #fff;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        .form-control:focus {
            border-color: #00c3ff;
            box-shadow: 0 0 15px rgba(0, 195, 255, 0.7);
            background-color: rgba(255, 255, 255, 0.5);
            color: #000;
        }
    </style>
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
                <button id="calculate-hours" class="btn btn-success btn-block">Calculer les heures travaillées</button>
                
                <h4 class="text-center mt-4" id="worked-hours"></h4>

                <div id="error-message" class="alert alert-danger d-none" role="alert">
                    ❌ Une erreur est survenue lors de l'enregistrement de vos données. Veuillez réessayer.
                </div>

                <div class="text-center mt-4">
                    <a href="enregistrer_heures.html" class="btn btn-primary">Retour</a>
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
                totalHours += 24;
            }

            document.getElementById("worked-hours").innerText = `Heures travaillées : ${totalHours.toFixed(2)} heures`;
        });

        function showError() {
            document.getElementById("error-message").classList.remove("d-none");
        }
    </script>
</body>
</html>
