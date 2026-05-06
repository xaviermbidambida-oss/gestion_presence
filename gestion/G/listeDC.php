<!DOCTYPE html>
    <html lang="fr">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Liste des Demandes de Congés - CAMTEL</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    </head>
    <body>
    <div class="container mt-5">
    <h2 class="text-center mb-4">Liste des Demandes de Congés</h2>
    <a href="SAtableau.html" class="btn btn-primary btn-back mb-3">Retour</a>

    <!-- FILTERS -->
    <div class="mb-3">
        <label for="statusFilter" class="form-label">Filtrer par statut :</label>
        <select class="form-select" id="statusFilter">
            <option value="all">Tous les statuts</option>
            <option value="Approuvé">Approuvé</option>
            <option value="Refusé">Refusé</option>
            <option value="En Attente">En Attente</option>
        </select>
    </div>

    <div class="mb-3">
    <canvas id="congesChart" width="400" height="200"></canvas>
    </div>

    <table class="table table-striped table-hover">
        <thead>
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
        <?php
        // Configuration de la connexion PDO
        $dsn = "mysql:host=localhost;dbname=gestion_presence";
        $username = "root";
        $password = "";
        try {
            // Connexion à la base de données
            $db = new PDO($dsn, $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Requête SQL pour récupérer les informations des demandes de congés
            $sql = "SELECT * FROM demandes_conges";
            $stmt = $db->prepare($sql);
            $stmt->execute();
            $data = [];

            // Affichage des données des demandes de congés dans le tableau
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $data[] = $row;
    echo "<tr data-status='" . $row["statut"] . "'>"; // Add status as a data attribute
    echo "<td>" . $row["matricule"] . "</td>"; // Matricule
    echo "<td>" . $row["nom"] . "</td>"; // Nom
    echo "<td>" . $row["prenom"] . "</td>"; // Prénom
    echo "<td>" . $row["date_debut"] . "</td>"; // Date de début
    echo "<td>" . $row["date_fin"] . "</td>"; // Date de fin
    echo "<td>" . $row["type_conge"] . "</td>"; // Type de congé
    echo "<td>" . $row["objet"] . "</td>"; // Objet
    echo "<td>" . $row["statut"] . "</td>"; // Statut
    echo "<td>" . $row["duree_conge"] . "</td>"; // Durée de congé
    echo "<td>" . $row["date_demande"] . "</td>"; // Date de demande
    echo "<td>" . $row["email"] . "</td>"; // Email

     // Actions pour gérer les demandes de congé
     echo "<td>";
     echo "<form method='post' action='approuver_conges.php' class='d-inline'>"; // Form to approve
     echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
     echo "<button type='submit' class='btn btn-success btn-sm'>✅ Approuver</button>";
     echo "</form> ";

    echo "<form method='post' action='refuser_conges.php' class='d-inline'>"; // Form to refuse
    echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
    echo "<button type='submit' class='btn btn-danger btn-sm'>❌ Refuser</button>";
    echo "</form> ";

    echo "<form method='post' action='mettre_en_attente_conges.php' class='d-inline'>"; // Form to put on hold
    echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
    echo "<button type='submit' class='btn btn-warning btn-sm'>⏳ Mettre en Attente</button>";
    echo "</form> ";

    echo "<a href='modifier_conges.php?id=" . $row["id"] . "' class='btn btn-primary btn-sm'>📝 Modifier</a> ";

    echo "<form method='post' action='supprimer_conges.php' class='d-inline'>"; // Form to delete
    echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
    echo "<button type='submit' class='btn btn-danger btn-sm'>🗑️ Supprimer</button>";
    echo "</form>";
    echo "</td>";
    echo "</tr>";
}
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage(); // Handle connection error
}
?>
</tbody>
    </table>

    <button onclick="window.print()" class="btn btn-warning">Imprimer la liste</button><br>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
    // Configuration des données des graphiques
    const congesData = <?php echo json_encode($data); ?>;

    // Group data by type_conge to create datasets for each leave type
    const leaveTypes = [...new Set(congesData.map(d => d.type_conge))]; // Get unique leave types
    const datasets = leaveTypes.map(type => {
        const typeData = congesData.filter(d => d.type_conge === type);
        return {
            label: type,
            data: typeData.map(d => d.duree_conge),
            backgroundColor: `rgba(${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, 0.4)`, // Randomize colors
            borderColor: `rgba(${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, ${Math.floor(Math.random() * 255)}, 1)`,
            borderWidth: 1,
        };
    });

    const labels = congesData.map(d => d.date_demande);
    const data = {
        labels: labels,
        datasets: datasets,
    };

    const config = {
        type: 'line',
        data: data,
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Durée des Congés (jours)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Date de Demande'
                    }
                }
            },
            plugins: {
                title: {
                    display: true,
                    text: 'Tendances des Demandes de Congés par Type',
                    font: {
                        size: 16
                    }
                },
                legend: {
                    display: true,
                    position: 'bottom', // Adjust legend position
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';

                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += context.parsed.y + ' jours';
                            }
                            return label;
                        }
                    }
                }
            }
        }
    };

    // Initialisation du graphique
    const congesChart = new Chart(
        document.getElementById('congesChart'),
        config
    );

    const statusFilter = document.getElementById('statusFilter');
    const leaveTableBody = document.getElementById('leaveTableBody');

    statusFilter.addEventListener('change', function() {
        const selectedStatus = statusFilter.value;

        // Iterate over all table rows
        for (let row of leaveTableBody.rows) {
            const rowStatus = row.dataset.status;

            if (selectedStatus === 'all' || selectedStatus === rowStatus) {
                row.style.display = ''; // Show the row
            } else {
                row.style.display = 'none'; // Hide the row
            }
        }
    });

    
    
</script>

<!-- Ajoutez ce canvas où vous souhaitez que le diagramme circulaire apparaisse -->
<canvas id="pieChart" width="200" height="200"></canvas>

<script>
   
    // Configuration des données pour le diagramme circulaire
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
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed !== null) {
                                label += context.parsed + ' demandes';
                            }
                            return label;
                        }
                    }
                }
            }
        }
    };

    // Initialisation du diagramme circulaire
    const pieChart = new Chart(
        document.getElementById('pieChart'),
        pieConfig
    );
</script>




    </body>
    </html>