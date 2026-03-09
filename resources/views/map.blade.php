<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Carte de suivi santé - Dakar</title>

    <!-- CSS Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        /* Style simple pour la carte */
        #map {
            height: 400px;
            width: 100%;
            border-radius: 8px;
            margin-top: 20px;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        h2 {
            color: #2c3e50;
        }
        p {
            color: #34495e;
            max-width: 600px;
        }
    </style>
</head>
<body>

    <section id="carte-salles-sport">
        <h2>Où s'entraîner à Dakar</h2>
        <p>Voici quelques lieux recommandés pour vos objectifs de santé :</p>
        <div id="map"></div>
    </section>

    <!-- JS Leaflet -->
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script>
        // Initialisation de la carte centrée sur Dakar
        var map = L.map('map').setView([14.6928, -17.4467], 13);

        // Ajout du fond de carte OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        // Ajout de quelques marqueurs avec popup
        L.marker([14.6928, -17.4467]).addTo(map)
            .bindPopup("<b>Salle FitZone</b><br>Dakar Plateau").openPopup();

        L.marker([14.7000, -17.4600]).addTo(map)
            .bindPopup("<b>Gym Performance</b><br>Almadies");

        L.marker([14.6800, -17.4300]).addTo(map)
            .bindPopup("<b>Wellness Club</b><br>Pikine");
    </script>

</body>
</html>
