<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Galerie de Photos</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(135deg, #74ebd5, #acb6e5);
      color: #212529;
      font-family: 'Arial', sans-serif;
    }
    .container {
      margin-top: 50px;
    }
    .header, .footer {
      background-color: #007bff;
      color: white;
      padding: 20px;
      border-radius: 10px;
      text-align: center;
    }
    .gallery-card {
      background: #ffffff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
      border-radius: 15px;
      padding: 20px;
      transition: transform 0.3s, box-shadow 0.3s;
    }
    .gallery-card:hover {
      transform: scale(1.03);
      box-shadow: 0 6px 20px rgba(0,0,0,0.3);
    }
    .gallery img {
      width: 100%;
      border-radius: 10px;
      transition: transform 0.2s, filter 0.2s;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    .gallery img:hover {
      transform: scale(1.08);
      filter: brightness(90%);
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h1>Galerie de Photos 🎨</h1>
      <a href="SAtableau.html" class="btn btn-light">Retour</a>
    </div>

    <div class="gallery-card mt-4">
      <h2 class="text-center">Diaporama</h2>
      <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img src="2020.jpg" class="d-block w-100" alt="2020">
          </div>
          <div class="carousel-item">
            <img src="2021.jpg" class="d-block w-100" alt="2021">
          </div>
          <div class="carousel-item">
            <img src="2022.jpg" class="d-block w-100" alt="2022">
          </div>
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
    </div>

    <div class="gallery-card mt-4">
      <h2 class="text-center">Galerie</h2>
      <div class="row gallery">
        <div class="col-md-4 col-sm-6 mb-4">
          <img src="2020.jpg" class="img-fluid" alt="2020">
        </div>
        <div class="col-md-4 col-sm-6 mb-4">
          <img src="2021.jpg" class="img-fluid" alt="2021">
        </div>
        <div class="col-md-4 col-sm-6 mb-4">
          <img src="2022.jpg" class="img-fluid" alt="2022">
        </div>
      </div>
    </div>

    <div class="footer mt-4">
      <p>Merci de votre visite ! 🌟</p>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
