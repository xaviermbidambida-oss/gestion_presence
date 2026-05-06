let map;
let selectedZone;
let markers = [];

function initMap() {
  map = new google.maps.Map(document.getElementById("map"), {
    center: { lat: 7.3697, lng: 12.3547 }, // Centre du Cameroun
    zoom: 7,
  });

  google.maps.event.addListener(map, 'click', function(event) {
    addMarker(event.latLng);
  });

  fetch('get-agents.php')
    .then(response => response.json())
    .then(data => {
      const agentSelect = document.getElementById('agent');
      data.forEach(agent => {
        const option = document.createElement('option');
        option.value = agent.id;
        option.textContent = `${agent.nom} ${agent.prenom}`;
        agentSelect.appendChild(option);
      });
    });
}

function addMarker(location) {
  clearMarkers();
  const marker = new google.maps.Marker({
    position: location,
    map: map
  });
  markers.push(marker);
  selectedZone = location;

  // Demander le nom de la zone
  selectedZone.nom_zone = prompt('Veuillez saisir le nom de la zone :');
}

function clearMarkers() {
  markers.forEach(marker => marker.setMap(null));
  markers = [];
}

document.getElementById('assignZoneForm').addEventListener('submit', function(e) {
  e.preventDefault();

  const agentId = document.getElementById('agent').value;
  const zone = selectedZone;

  if (!zone || !zone.nom_zone) {
    alert('Veuillez sélectionner une zone sur la carte et entrer son nom.');
    return;
  }

  const zoneData = {
    lat: zone.lat(),
    lng: zone.lng(),
    nom_zone: zone.nom_zone
  };

  fetch('assign-zone.php', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({ agentId, zone: zoneData })
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      alert('Zone attribuée avec succès');
    } else {
      alert('Erreur lors de l\'attribution de la zone');
    }
  });
});
