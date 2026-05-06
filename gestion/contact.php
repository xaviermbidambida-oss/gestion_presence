<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <title>Contacts CAMTEL</title>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4 text-primary">Contacts CAMTEL</h1>
        <div class="row mb-3">
            <div class="col-md-6 offset-md-3">
                <a href="enregistrer_heures.html" class="btn btn-info btn-block">🔙 Retour</a>
            </div>
        </div>
        <table class="table table-striped table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $contacts = [
                    ['name' => 'Jean Dupont', 'email' => 'jean.dupont@camtel.cm', 'phone' => '0123456789'],
                    ['name' => 'Marie Curie', 'email' => 'marie.curie@camtel.cm', 'phone' => '0987654321'],
                    ['name' => 'Pierre Fabre', 'email' => 'pierre.fabre@camtel.cm', 'phone' => '0147856321'],
                    ['name' => 'Sophie Marceau', 'email' => 'sophie.marceau@camtel.cm', 'phone' => '0876543210'],
                    ['name' => 'Julien Lafont', 'email' => 'julien.lafont@camtel.cm', 'phone' => '0654321987'],
                    ['name' => 'Alice Dupuis', 'email' => 'alice.dupuis@camtel.cm', 'phone' => '0743216549'],
                    ['name' => 'Lucas Martin', 'email' => 'lucas.martin@camtel.cm', 'phone' => '0421356789'],
                    ['name' => 'Emma Petit', 'email' => 'emma.petit@camtel.cm', 'phone' => '0369875432'],
                    ['name' => 'Maxime Renault', 'email' => 'maxime.renault@camtel.cm', 'phone' => '0543210987'],
                    ['name' => 'Clara Richard', 'email' => 'clara.richard@camtel.cm', 'phone' => '0654321098'],
                    ['name' => 'Victor Hugo', 'email' => 'victor.hugo@camtel.cm', 'phone' => '0765432109'],
                    ['name' => 'Anna Belle', 'email' => 'anna.belle@camtel.cm', 'phone' => '0876543201'],
                    ['name' => 'Thomas Edison', 'email' => 'thomas.edison@camtel.cm', 'phone' => '0987654301'],
                    ['name' => 'Chloé Moreau', 'email' => 'chloe.moreau@camtel.cm', 'phone' => '0123456788'],
                    ['name' => 'Ali Baba', 'email' => 'ali.baba@camtel.cm', 'phone' => '0456789123'],
                    ['name' => 'Nina Simone', 'email' => 'nina.simone@camtel.cm', 'phone' => '0477123456'],
                    ['name' => 'Paul Valéry', 'email' => 'paul.valery@camtel.cm', 'phone' => '0589235467'],
                    ['name' => 'Cécile Duflot', 'email' => 'cecile.duflot@camtel.cm', 'phone' => '0612345789'],
                    ['name' => 'Louis Pasteur', 'email' => 'louis.pasteur@camtel.cm', 'phone' => '0758432165'],
                    ['name' => 'Julie Renault', 'email' => 'julie.renault@camtel.cm', 'phone' => '0896543214'],
                    ['name' => 'Boris Vian', 'email' => 'boris.vian@camtel.cm', 'phone' => '0345678901'],
                    ['name' => 'Léa Petit', 'email' => 'lea.petit@camtel.cm', 'phone' => '0789012345'],
                    ['name' => 'Clément Lemoine', 'email' => 'clement.lemoine@camtel.cm', 'phone' => '0567891234'],
                    ['name' => 'Camille Corot', 'email' => 'camille.corot@camtel.cm', 'phone' => '0345789123'],
                    ['name' => 'Gabriel Garcia', 'email' => 'gabriel.garcia@camtel.cm', 'phone' => '0498765432'],
                    ['name' => 'Hélène Grimaud', 'email' => 'helene.grimaud@camtel.cm', 'phone' => '0723456789'],
                    ['name'=> 'Nicolas Cage','email' => 'nicolas.cage@camtel.cm', 'phone' => '0678901234'],
                    ['name' => 'Charlotte Gainsbourg', 'email' => 'charlotte.gainsbourg@camtel.cm', 'phone' => '0187654321'],
                    ['name' => 'Samuel Beckett', 'email' => 'samuel.beckett@camtel.cm', 'phone' => '0456789012'],
                    ['name' => 'Françoise Sagan', 'email' => 'francoise.sagan@camtel.cm', 'phone' => '0246813579'],
                    ['name' => 'Patrice Lumumba', 'email' => 'patrice.lumumba@camtel.cm', 'phone' => '0846423259'],
                    ['name' => 'Gérard Depardieu', 'email' => 'gerard.depardieu@camtel.cm', 'phone' => '0456123457'],
                    ['name' => 'Zinedine Zidane', 'email' => 'zinedine.zidane@camtel.cm', 'phone' => '0789182736'],
                    ['name' => 'Omar Sy', 'email' => 'omar.sy@camtel.cm', 'phone' => '0678512349'],
                ];

                foreach ($contacts as $index => $contact) {
                    echo "<tr>
                            <td>{$index}</td>
                            <td>{$contact['name']}</td>
                            <td>{$contact['email']}</td>
                            <td>{$contact['phone']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>