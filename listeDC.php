<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Liste des Demandes de Congés - CAMTEL</title>
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-back {
            background-color: #007bff;
            color: white;
        }
        h2 {
            color: #333;
            font-weight: bold;
        }
        table {
            border-radius: 8px;
            overflow: hidden;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Liste des Demandes de Congés</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back mb-3">Retour</a>

        <div class="mb-3">
            <label for="statusFilter" class="form-label">Filtrer par statut :</label>
            <select class="form-select" id="statusFilter">
                <option value="all">Tous les statuts</option>
                <option value="Approuvé">Approuvé</option>
                <option value="Refusé">Refusé</option>
                <option value="En Attente">En Attente</option>
            </select>
        </div>

        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date Début</th>
                    <th>Date Fin</th>
                    <th>Type de Congé</th>
                    <th>Statut</th>
                    <th>Durée (jours)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="leaveTableBody">
                <?php
                try {
                    $db = new PDO("mysql:host=localhost;dbname=gestion_presence", "root", "");
                    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                    $sql = "SELECT id, matricule, nom, prenom, date_debut, date_fin, type_conge, statut, duree_conge FROM demandes_conges";
                    $stmt = $db->prepare($sql);
                    $stmt->execute();
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr data-status='" . $row["statut"] . "'>";
                        echo "<td>" . $row["matricule"] . "</td>";
                        echo "<td>" . $row["nom"] . "</td>";
                        echo "<td>" . $row["prenom"] . "</td>";
                        echo "<td>" . $row["date_debut"] . "</td>";
                        echo "<td>" . $row["date_fin"] . "</td>";
                        echo "<td>" . $row["type_conge"] . "</td>";
                        echo "<td>" . $row["statut"] . "</td>";
                        echo "<td>" . $row["duree_conge"] . "</td>";
                        echo "<td><a href='modifier_conges.php?id=" . $row["id"] . "' class='btn btn-primary btn-sm'>📝 Modifier</a></td>";
                        echo "</tr>";
                    }
                } catch (PDOException $e) {
                    echo "Erreur : " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
        <button onclick="window.print()" class="btn btn-warning">Imprimer la liste</button>
    </div>

    <script>
        document.getElementById('statusFilter').addEventListener('change', function () {
            const selectedStatus = this.value;
            document.querySelectorAll('#leaveTableBody tr').forEach(row => {
                row.style.display = (selectedStatus === 'all' || row.dataset.status === selectedStatus) ? '' : 'none';
            });
        });
    </script>
</body>
</html>