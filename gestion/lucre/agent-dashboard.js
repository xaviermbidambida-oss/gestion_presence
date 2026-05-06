document.addEventListener('DOMContentLoaded', function () {
    // Récupérer et afficher les points de vente
    fetch('get-points-de-vente.php')
      .then(response => response.json())
      .then(data => {
        const pointsDeVenteList = document.getElementById('pointsDeVenteList');
        data.forEach(pdv => {
          const pdvItem = document.createElement('div');
          pdvItem.classList.add('card', 'mt-2');
          pdvItem.innerHTML = `
            <div class="card-body">
              <h5 class="card-title">${pdv.nom}</h5>
              <p class="card-text">${pdv.adresse}</p>
              <button class="btn btn-danger" onclick="deletePdv(${pdv.id})">Supprimer</button>
            </div>
          `;
          pointsDeVenteList.appendChild(pdvItem);
        });
      });
  
    // Enregistrer un nouveau point de vente
    document.getElementById('addPdvForm').addEventListener('submit', function (e) {
      e.preventDefault();
  
      const nom = document.getElementById('nom').value;
      const adresse = document.getElementById('adresse').value;
  
      fetch('add-pdv.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ nom, adresse })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Rafraîchir la liste des points de vente
          location.reload();
        } else {
          alert('Erreur lors de l\'enregistrement du point de vente');
        }
      });
    });
  });
  
  function deletePdv(id) {
    fetch('delete-pdv.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ id })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Rafraîchir la liste des points de vente
        location.reload();
      } else {
        alert('Erreur lors de la suppression du point de vente');
      }
    });
  }
  