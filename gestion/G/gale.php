<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galerie de Photos</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .gallery img {
            border-radius: 10px;
            transition: transform 0.2s, filter 0.2s;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .gallery img:hover {
            transform: scale(1.08);
            filter: brightness(90%);
        }
        .card {
            margin-bottom: 30px;
        }
        .btn-custom {
            margin-bottom: 20px;
        }
        .carousel-item img {
            max-height: 600px;
            object-fit: contain;
        }
    </style>
</head>
<body>
    <div class="text-center">
        <a href="SAtableau.html" class="btn btn-danger btn-custom">🔙 Retourner vers le Tableau de Bord</a>
    </div>

    <div class="container my-5">
        <h1 class="text-center mb-4">Galerie de Photos 🎨</h1>

        <!-- Diaporama -->
        <div id="carouselExampleControls" class="carousel slide mb-5" data-ride="carousel">
            <div class="carousel-inner">
                <?php
                $images = [
                    '2020.jpg', '2021.jpg', '2022.jpg', '2023.jpg', 
                    '2024.jpg', '2025.jpg', '2026.jpg', '2027.jpg', 
                    '2028.jpg', '2029.jpg', '2030.jpg', '2031.jpg'
                ];
                
                foreach ($images as $index => $image) {
                    $activeClass = $index === 0 ? 'active' : ''; // Activer le premier diapo
                    echo '<div class="carousel-item ' . $activeClass . '">';
                    echo '<img src="' . $image . '" class="d-block w-100" alt="Image ' . htmlspecialchars($image) . '">';
                    echo '</div>';
                }
                ?>
            </div>
            <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Précédent</span>
            </a>
            <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Suivant</span>
            </a>
        </div>

        <!-- Galeries de photos -->
        <div class="row gallery">
            <?php
            foreach ($images as $image) {
                echo '<div class="col-md-4 col-sm-6">';
                echo '<div class="card">';
                echo '<img src="' . $image . '" class="card-img-top" alt="Image" />';
                echo '<div class="card-body">';
                echo '<h5 class="card-title">Image: ' . htmlspecialchars($image) . '</h5>';
                echo '</div>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.0.7/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>