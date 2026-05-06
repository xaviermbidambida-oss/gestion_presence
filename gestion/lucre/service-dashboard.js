document.addEventListener('DOMContentLoaded', function () {
    // Récupérer et afficher les agents de terrain
    fetch('get-agents.php')
      .then(response => response.json())
      .then(data => {
        const agentsList = document.getElementById('agentsList');
        data.forEach(agent => {
          const agentItem = document.createElement('div');
          agentItem.classList.add('card', 'mt-2');
          agentItem.innerHTML = `
            <div class="card-body">
              <h5 class="card-title">${agent.nom} ${agent.prenom}</h5>
              <p class="card-text">Zone: ${agent.zone}</p>
              <button class="btn btn-danger" onclick="deleteAgent(${agent.id})">Supprimer</button>
              <button class="btn btn-warning" onclick="blockAgent(${agent.id})">Bloquer</button>
            </div>
          `;
          agentsList.appendChild(agentItem);
        });
      });
  
    // Créer un agent de terrain
    document.getElementById('createAgentForm').addEventListener('submit', function (e) {
      e.preventDefault();
  
      const nom = document.getElementById('nom').value;
      const prenom = document.getElementById('prenom').value;
      const matricule = document.getElementById('matricule').value;
      const mot_de_passe = document.getElementById('mot_de_passe').value;
      const zone = document.getElementById('zone').value;
  
      fetch('create-agent.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ nom, prenom, matricule, mot_de_passe, zone })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Rafraîchir la liste des agents
          location.reload();
        } else {
          alert('Erreur lors de la création de l\'agent');
        }
      });
    });
  });
  
  function deleteAgent(id) {
    fetch('delete-agent.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ id })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Rafraîchir la liste des agents
        location.reload();
      } else {
        alert('Erreur lors de la suppression de l\'agent');
      }
    });
  }
  
  function blockAgent(id) {
    fetch('block-agent.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ id })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        // Rafraîchir la liste des agents
        location.reload();
      } else {
        alert('Erreur lors du blocage de l\'agent');
      }
    });
  }
  