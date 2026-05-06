<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Liste des Demandes de Congés - CAMTEL</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
        }

        .table {
            margin-top: 30px;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f1f1f1;
        }

        .table-hover tbody tr:hover {
            background-color: #e0f7fa;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .btn-sm {
            padding: 8px 12px;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }

        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }

        .btn-back {
            font-size: 16px;
            margin-bottom: 20px;
        }

        .chart-container {
            margin-top: 50px;
            margin-bottom: 30px;
        }

        .form-label {
            font-weight: bold;
        }

        .dropdown-item:hover {
            background-color: #007bff;
            color: white;
        }

        .modal-header {
            background-color: #007bff;
            color: #fff;
        }

        .modal-footer {
            background-color: #f8f9fa;
        }

        .btn-tooltip {
            position: relative;
        }

        .btn-tooltip .tooltip-text {
            visibility: hidden;
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(0, 0, 0, 0.75);
            color: #fff;
            text-align: center;
            padding: 5px;
            border-radius: 4px;
            font-size: 12px;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .btn-tooltip:hover .tooltip-text {
            visibility: visible;
            opacity: 1;
        }

        /* Pour réduire les boutons */
        .btn-sm {
            padding: 5px 10px;
            font-size: 14px;
        }

        .btn {
            font-size: 14px;
            padding: 8px 16px;
        }

        /* Style de la table */
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
    </style>
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4 text-primary">Liste des Demandes de Congés</h2>
        <a href="SAtableau.html" class="btn btn-back btn-secondary"><i class="fas fa-arrow-left"></i> Retour</a>

        <!-- Filters Section -->
        <div class="row mb-4">
            <div class="col-md-4">
                <!-- Formulaire de filtrage -->
                <form method="post" action="page_avec_tableau.php">
                    <label for="statusFilter" class="form-label">Filtrer par statut :</label>
                    <select class="form-select" id="statusFilter" name="statusFilter" onchange="this.form.submit()">
                        <option value="all" <?= (isset($statusFilter) && $statusFilter == 'all') ? 'selected' : '' ?>>Tous les statuts</option>
                        <option value="Approuvé" <?= (isset($statusFilter) && $statusFilter == 'Approuvé') ? 'selected' : '' ?>>Approuvé</option>
                        <option value="Refusé" <?= (isset($statusFilter) && $statusFilter == 'Refusé') ? 'selected' : '' ?>>Refusé</option>
                        <option value="En Attente" <?= (isset($statusFilter) && $statusFilter == 'En Attente') ? 'selected' : '' ?>>En Attente</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="chart-container row">
            <div class="col-md-6">
                <h4 class="text-center text-primary">Répartition des Types de Congé</h4>
                <canvas id="pieChart" width="400" height="200"></canvas>
            </div>
            <div class="col-md-6">
                <h4 class="text-center text-primary">Tendances des Demandes de Congés</h4>
                <canvas id="congesChart" width="400" height="200"></canvas>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date Début</th>
                        <th>Date Fin</th>
                        <th>Type de Congé</th>
                        <th>Objet</th>
                        <th>Statut</th>
                        <th>Durée (en jours)</th>
                        <th>Date de Demande</th>
                        <th>Email</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="leaveTableBody">
                    <!-- PHP pour récupérer les données de la base -->
                    <?php
                    // Configuration de la connexion PDO
                    $dsn = "mysql:host=localhost;dbname=gestion_presence";
                    $username = "root";
                    $password = "";
                    try {
                        $db = new PDO($dsn, $username, $password);
                        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                        // Filtrage par statut
                        $statusFilter = isset($_POST['statusFilter']) ? $_POST['statusFilter'] : 'all';
                        if ($statusFilter == 'all') {
                            $sql = "SELECT * FROM demandes_conges";
                        } else {
                            $sql = "SELECT * FROM demandes_conges WHERE statut = :status";
                        }

                        $stmt = $db->prepare($sql);

                        if ($statusFilter !== 'all') {
                            $stmt->bindParam(':status', $statusFilter);
                        }

                        $stmt->execute();
                        $data = [];

                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $data[] = $row;
                            echo "<tr data-status='" . $row["statut"] . "'>";
                            echo "<td>" . $row["matricule"] . "</td>";
                            echo "<td>" . $row["nom"] . "</td>";
                            echo "<td>" . $row["prenom"] . "</td>";
                            echo "<td>" . $row["date_debut"] . "</td>";
                            echo "<td>" . $row["date_fin"] . "</td>";
                            echo "<td>" . $row["type_conge"] . "</td>";
                            echo "<td>" . $row["objet"] . "</td>";
                            echo "<td>" . $row["statut"] . "</td>";
                            echo "<td>" . $row["duree_conge"] . "</td>";
                            echo "<td>" . $row["date_demande"] . "</td>";
                            echo "<td>" . $row["email"] . "</td>";
                            echo "<td class='d-flex justify-content-center'>";
                            // Actions de modification, approbation, refus, etc.
                            echo "<form method='post' action='approuver_conges.php' class='d-inline-block btn-tooltip'>";
                            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
                            echo "<button type='submit' class='btn btn-success btn-sm' title='Approuver'>✅</button>";
                            echo "</form>";

                            echo "<form method='post' action='refuser_conges.php' class='d-inline-block btn-tooltip'>";
                            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
                            echo "<button type='submit' class='btn btn-danger btn-sm' title='Refuser'>❌</button>";
                            echo "</form>";

                            echo "<form method='post' action='mettre_en_attente_conges.php' class='d-inline-block btn-tooltip'>";
                            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
                            echo "<button type='submit' class='btn btn-warning btn-sm' title='Mettre en Attente'>⏳</button>";
                            echo "</form>";

                            echo "<a href='modifier_conges.php?id=" . $row["id"] . "' class='btn btn-primary btn-sm btn-tooltip' title='Modifier'>📝</a>";

                            echo "<form method='post' action='supprimer_conges.php' class='d-inline-block btn-tooltip'>";
                            echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
                            echo "<button type='submit' class='btn btn-danger btn-sm' title='Supprimer'>🗑️</button>";
                            echo "</form>";

                            echo "</td>";
                            echo "</tr>";
                        }
                    } catch (PDOException $e) {
                        echo "Erreur de connexion : " . $e->getMessage();
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3">
            <button onclick="window.print()" class="btn btn-warning">Imprimer la liste</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        // Graphique des Tendances des Demandes de Congés
        const congesData = <?php echo json_encode($data); ?>;
        
        const dates = [...new Set(congesData.map(d => d.date_demande))];
        const trendData = {
            labels: dates,
            datasets: [{
                label: 'Demandes de Congés',
                data: dates.map(date => congesData.filter(d => d.date_demande === date).length),
                fill: false,
                borderColor: 'rgb(75, 192, 192)',
                tension: 0.1
            }]
        };

        const trendConfig = {
            type: 'line',
            data: trendData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Tendances des Demandes de Congés'
                    }
                }
            }
        };

        // Créer le graphique de tendances
        new Chart(document.getElementById('congesChart'), trendConfig);

        // Graphique des Types de Congé
        const leaveTypes = [...new Set(congesData.map(d => d.type_conge))]; 
        const pieData = {
            labels: leaveTypes,
            datasets: [{
                label: 'Types de Congé',
                data: leaveTypes.map(type => congesData.filter(d => d.type_conge === type).length),
                backgroundColor: [
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)'
                ],
                borderColor: [
                    'rgba(75, 192, 192, 1)',
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)'
                ],
                borderWidth: 1
            }]
        };

        const pieConfig = {
            type: 'pie',
            data: pieData,
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Répartition des Types de Congé'
                    }
                }
            }
        };

        // Créer le graphique circulaire
        new Chart(document.getElementById('pieChart'), pieConfig);
    </script>
</body>

</html>
