<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Heures Enregistrées</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .print-area {
            display: none;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Heures Enregistrées</h1>
        <div class="text-right mb-3">
            <button class="btn btn-primary" id="print-btn">Imprimer</button>
        </div>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Heure de début</th>
                    <th>Heure de fin</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="data-tbody">
                <!-- Les données des heures seront injectées ici -->
            </tbody>
        </table>

        <h2>Ajouter / Modifier une heure</h2>
        <form id="hour-form">
            <input type="hidden" id="hour-id" value="">
            <div class="form-group">
                <label>Date</label>
                <input type="date" class="form-control" id="date" required>
            </div>
            <div class="form-group">
                <label>Heure de début</label>
                <input type="time" class="form-control" id="debut" required>
            </div>
            <div class="form-group">
                <label>Heure de fin</label>
                <input type="time" class="form-control" id="fin" required>
            </div>
            <button type="submit" class="btn btn-success">Ajouter / Modifier</button>
        </form>
    </div>

    <script>
        const heuresData = [
            { id: 1, date: '2023-09-01', debut: '08:00', fin: '16:00', duree: '8h' },
            { id: 2, date: '2023-09-02', debut: '09:00', fin: '17:00', duree: '8h' },
        ];

        function afficherDonnees() {
            const tbody = document.getElementById('data-tbody');
            tbody.innerHTML = '';
            heuresData.forEach(heure => {
                const row = `
                    <tr>
                        <td>${heure.id}</td>
                        <td>${heure.date}</td>
                        <td>${heure.debut}</td>
                        <td>${heure.fin}</td>
                        <td>${heure.duree}</td>
                        <td>
                            <button class="btn btn-warning" onclick="modifier(${heure.id})">Modifier</button>
                            <button class="btn btn-danger" onclick="supprimer(${heure.id})">Supprimer</button>
                        </td>
                    </tr>`;
                tbody.innerHTML += row;
            });
        }

        function imprimer() {
            const printContents = document.querySelector('.container').innerHTML;
            const win = window.open('', '', 'height=400,width=600');
            win.document.write('<html><head><title>Impression</title>');
            win.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
            win.document.write('</head><body>');
            win.document.write(printContents);
            win.document.write('</body></html>');
            win.document.close();
            win.print();
        }

        function modifier(id) {
            const heure = heuresData.find(h => h.id === id);
            document.getElementById('hour-id').value = hour.id;
            document.getElementById('date').value = hour.date;
            document.getElementById('debut').value = hour.debut;
            document.getElementById('fin').value = hour.fin;
        }

        function supprimer(id) {
            const index = heuresData.findIndex(h => h.id === id);
            if (index > -1) {
                heuresData.splice(index, 1);
                afficherDonnees();
            }
        }

        document.getElementById('hour-form').onsubmit = function(event) {
            event.preventDefault();
            const id = parseInt(document.getElementById('hour-id').value);
            const date = document.getElementById('date').value;
            const debut = document.getElementById('debut').value;
            const fin = document.getElementById('fin').value;
            const duree = `${(new Date(`01/01/2000 ${fin}`) - new Date(`01/01/2000 ${debut}`)) / (1000 * 60 * 60)}h`;

            if (isNaN(id)) {
                heuresData.push({ id: heuresData.length + 1, date, debut, fin, duree });
            } else {
                const index = heuresData.findIndex(h => h.id === id);
                heuresData[index] = { id, date, debut, fin, duree };
            }

            document.getElementById('hour-form').reset();
            afficherDonnees();
        };

        document.getElementById('print-btn').onclick = imprimer;

        afficherDonnees();
    </script>
</body>
</html>