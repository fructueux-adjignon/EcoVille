<?php
session_start();
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carte Interactive - EcoParakou</title>
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        * {
            padding: 0;
            margin: 0;
            font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
        }
        
        body {
            background-color: rgb(231, 231, 231);
        }
        
        header {
            background-color: rgb(48, 197, 48);
            padding: 20px 0;
        }
        
        nav {
            width: 90%;
            margin: 0 auto;
        }
        
        nav>ul {
            display: flex;
            list-style-type: none;
        }
        
        nav>ul>li {
            margin-left: 30px;
        }
        
        nav>ul>li>a:hover {
            border-bottom: solid 3px white;
        }
        
        nav>ul>li>a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        
        .pt {
            text-align: center;
            margin: 40px 0 30px;
            color: #333;
        }
        
        .pt>span {
            color: rgb(48, 197, 48);
        }
        
        .map-container {
            background-color: white;
            width: 90%;
            margin: 0 auto;
            padding: 20px;
            border-radius: 20px;
            box-shadow: 0px 5px 15px rgba(0,0,0,0.1);
            height: 600px;
            position: relative;
        }
        
        #map {
            width: 100%;
            height: 100%;
            border-radius: 15px;
            z-index: 1;
        }
        
        .map-controls {
            display: flex;
            justify-content: space-between;
            width: 90%;
            margin: 20px auto;
            background-color: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0px 3px 10px rgba(0,0,0,0.1);
        }
        
        .filter-section {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 10px 20px;
            border: 2px solid rgb(48, 197, 48);
            background-color: white;
            color: rgb(48, 197, 48);
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background-color: rgb(48, 197, 48);
            color: white;
        }
        
        .legend {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .color-box {
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }
        
        .red { background-color: #ff4444; }
        .green { background-color: rgb(48, 197, 48); }
        .blue { background-color: #3498db; }
        .yellow { background-color: #ffcc00; }
        .orange { background-color: #ff8800; }
        .purple { background-color: #9b59b6; }
        
        .location-controls {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 1000;
            background: white;
            padding: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        .locate-btn {
            background-color: rgb(48, 197, 48);
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .popup-content {
            min-width: 200px;
        }
        
        .popup-img {
            max-width: 100%;
            max-height: 150px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .popup-status {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: bold;
            margin-top: 5px;
        }
        
        .status-waiting { background-color: #ffcc00; color: #333; }
        .status-validated { background-color: rgb(48, 197, 48); color: white; }
        .status-treated { background-color: #3498db; color: white; }
        
        footer {
            background-color: #333;
            color: white;
            padding: 40px;
            margin-top: 80px;
            text-align: center;
        }
        
        footer>p {
            margin-top: 15px;
            color: #ccc;
        }
        
        .footer-menu>a {
            color: rgb(48, 197, 48);
            text-decoration: none;
            margin: 0 15px;
        }
        
        .footer-menu>a:hover {
            text-decoration: underline;
        }
        
        .loading {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
            color: #666;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="acceuil.html">Accueil</a></li>
                <li><a href="signalement.html">Signalement</a></li>
                <li><a href="carte.php">Carte</a></li>
                <li><a href="recompenses.php">Récompenses</a></li>
                <li><a href="profil.php">Profil</a></li>
                <li><a href="<?php echo isset($_SESSION['user_id']) ? 'logout.php' : 'connexion.html'; ?>">
                    <?php echo isset($_SESSION['user_id']) ? 'Déconnexion' : 'Inscription|Connexion'; ?>
                </a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1 class="pt">Carte <span>Interactive</span> des Déchets</h1>
        
        <div class="map-controls">
            <div class="filter-section">
                <button class="filter-btn active" data-type="all">Tous les déchets</button>
                <button class="filter-btn" data-type="plastique">Plastique</button>
                <button class="filter-btn" data-type="organique">Organique</button>
                <button class="filter-btn" data-type="verre">Verre</button>
                <button class="filter-btn" data-type="electronique">Électronique</button>
                <button class="filter-btn" data-type="metal">Métal</button>
                <button class="filter-btn" data-type="papier">Papier</button>
            </div>
            
            <div class="legend">
                <div class="legend-item">
                    <div class="color-box red"></div>
                    <span>En attente</span>
                </div>
                <div class="legend-item">
                    <div class="color-box green"></div>
                    <span>Traité</span>
                </div>
                <div class="legend-item">
                    <div class="color-box blue"></div>
                    <span>Validé</span>
                </div>
                <div class="legend-item">
                    <div class="color-box yellow"></div>
                    <span>Poubelle publique</span>
                </div>
                <div class="legend-item">
                    <div class="color-box orange"></div>
                    <span>Centre de tri</span>
                </div>
            </div>
        </div>
        
        <div class="map-container">
            <div id="map"></div>
            <div class="location-controls">
                <button class="locate-btn" onclick="locateUser()">📍 Ma position</button>
            </div>
        </div>
        
        <!-- Informations sur les points de collecte -->
        <div style="width: 90%; margin: 30px auto; background: white; padding: 20px; border-radius: 15px;">
            <h3 style="color: rgb(48, 197, 48); margin-bottom: 15px;">Points de collecte à Parakou</h3>
            <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px;">
                    <h4>🗑️ Poubelles publiques</h4>
                    <ul style="margin-top: 10px;">
                        <li>Marché Central - 20 poubelles</li>
                        <li>Gare routière - 15 poubelles</li>
                        <li>Université - 30 poubelles</li>
                        <li>Stade Municipal - 10 poubelles</li>
                    </ul>
                </div>
                <div style="flex: 1; min-width: 250px;">
                    <h4>🏭 Centres de tri</h4>
                    <ul style="margin-top: 10px;">
                        <li>Centre de Tri Nord (Quartier Tchatchou)</li>
                        <li>Centre de Tri Sud (Quartier Attakè)</li>
                        <li>Centre de recyclage plastique</li>
                    </ul>
                </div>
                <div style="flex: 1; min-width: 250px;">
                    <h4>📅 Jours de collecte</h4>
                    <ul style="margin-top: 10px;">
                        <li>Lundi & Jeudi : Quartiers Nord</li>
                        <li>Mardi & Vendredi : Quartiers Sud</li>
                        <li>Mercredi & Samedi : Centre-ville</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <h2><span style="color: rgb(48, 197, 48);">ECO</span>PARAKOU</h2>
        <p>Une plateforme pour une ville plus propre et durable.</p>
        <div class="footer-menu">
            <a href="acceuil.html">Accueil</a>
            <a href="signalement.html">Signalement</a>
            <a href="carte.php">Carte</a>
            <a href="recompenses.php">Récompenses</a>
            <a href="contact.php">Contact</a>
            <a href="profil.php">Profil</a>
            <a href="<?php echo isset($_SESSION['user_id']) ? 'logout.php' : 'inscription.html'; ?>">
                <?php echo isset($_SESSION['user_id']) ? 'Déconnexion' : 'Inscription|Connexion'; ?>
            </a>
        </div>
        <p>@2025 EcoParakou. Tous droits réservés.</p>
    </footer>

    <script>
        // Centre de Parakou (coordonnées approximatives)
        const parakouCenter = [9.3400, 2.6200];
        
        // Initialiser la carte
        const map = L.map('map').setView(parakouCenter, 13);
        
        // Ajouter les tuiles OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);
        
        // Variables pour stocker les marqueurs
        let allMarkers = [];
        let currentMarkers = [];
        
        // Icônes personnalisées
        const icons = {
            waiting: L.divIcon({
                className: 'custom-icon',
                html: '<div style="background-color: #ff4444; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>',
                iconSize: [24, 24]
            }),
            validated: L.divIcon({
                className: 'custom-icon',
                html: '<div style="background-color: rgb(48, 197, 48); width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>',
                iconSize: [24, 24]
            }),
            treated: L.divIcon({
                className: 'custom-icon',
                html: '<div style="background-color: #3498db; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;"></div>',
                iconSize: [24, 24]
            }),
            trash: L.divIcon({
                className: 'custom-icon',
                html: '<div style="background-color: #ffcc00; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;">🗑️</div>',
                iconSize: [24, 24]
            }),
            recycling: L.divIcon({
                className: 'custom-icon',
                html: '<div style="background-color: #ff8800; width: 20px; height: 20px; border-radius: 50%; border: 2px solid white;">♻️</div>',
                iconSize: [24, 24]
            })
        };
        
        // Données des signalements (en réalité, vous les récupéreriez via AJAX)
        const signalements = [
            // Signalements réels (coordonnées approximatives de Parakou)
            { id: 1, lat: 9.345, lng: 2.625, type: "plastique", status: "waiting", 
              location: "Marché Central", description: "Déchets plastiques accumulés", 
              date: "20 mars 2025", user: "Jean D." },
            
            { id: 2, lat: 9.335, lng: 2.615, type: "organique", status: "treated", 
              location: "Rue du Marché", description: "Déchets alimentaires", 
              date: "18 mars 2025", user: "Marie K." },
            
            { id: 3, lat: 9.350, lng: 2.630, type: "electronique", status: "validated", 
              location: "Quartier Tchatchou", description: "Vieil ordinateur abandonné", 
              date: "15 mars 2025", user: "Paul B." },
            
            { id: 4, lat: 9.325, lng: 2.610, type: "verre", status: "waiting", 
              location: "Avenue de la Gare", description: "Bouteilles en verre cassées", 
              date: "22 mars 2025", user: "Sophie M." },
            
            { id: 5, lat: 9.340, lng: 2.635, type: "plastique", status: "treated", 
              location: "Stade Municipal", description: "Sacs plastiques éparpillés", 
              date: "19 mars 2025", user: "Thomas L." }
        ];
        
        // Points de collecte fixes
        const collectPoints = [
            { lat: 9.342, lng: 2.622, type: "trash", name: "Poubelle publique - Marché", capacity: "20 sacs" },
            { lat: 9.338, lng: 2.618, type: "trash", name: "Poubelle - Gare routière", capacity: "15 sacs" },
            { lat: 9.347, lng: 2.628, type: "recycling", name: "Centre de Tri Nord", capacity: "Recyclage plastique" },
            { lat: 9.332, lng: 2.612, type: "recycling", name: "Centre de Tri Sud", capacity: "Tous déchets" },
            { lat: 9.355, lng: 2.640, type: "trash", name: "Poubelle - Université", capacity: "30 sacs" }
        ];
        
        // Fonction pour créer le contenu du popup
        function createPopupContent(data) {
            let statusText = "";
            let statusClass = "";
            
            switch(data.status) {
                case "waiting":
                    statusText = "EN ATTENTE";
                    statusClass = "status-waiting";
                    break;
                case "validated":
                    statusText = "VALIDÉ";
                    statusClass = "status-validated";
                    break;
                case "treated":
                    statusText = "TRAITÉ";
                    statusClass = "status-treated";
                    break;
            }
            
            return `
                <div class="popup-content">
                    <h3>${data.type.toUpperCase()}</h3>
                    <p><strong>Lieu:</strong> ${data.location}</p>
                    <p><strong>Description:</strong> ${data.description}</p>
                    <p><strong>Date:</strong> ${data.date}</p>
                    <p><strong>Signalé par:</strong> ${data.user}</p>
                    ${statusText ? `<span class="popup-status ${statusClass}">${statusText}</span>` : ''}
                    ${data.capacity ? `<p><strong>Capacité:</strong> ${data.capacity}</p>` : ''}
                </div>
            `;
        }
        
        // Ajouter les signalements sur la carte
        function addSignalements(filterType = "all") {
            // Supprimer les marqueurs existants
            currentMarkers.forEach(marker => map.removeLayer(marker));
            currentMarkers = [];
            
            // Ajouter les signalements filtrés
            signalements.forEach(signal => {
                if (filterType === "all" || signal.type === filterType) {
                    const icon = icons[signal.status] || icons.waiting;
                    const marker = L.marker([signal.lat, signal.lng], { icon: icon })
                        .addTo(map)
                        .bindPopup(createPopupContent(signal));
                    
                    currentMarkers.push(marker);
                    allMarkers.push(marker);
                }
            });
            
            // Ajouter les points de collecte
            collectPoints.forEach(point => {
                const icon = icons[point.type] || icons.trash;
                const marker = L.marker([point.lat, point.lng], { icon: icon })
                    .addTo(map)
                    .bindPopup(createPopupContent(point));
                
                currentMarkers.push(marker);
                allMarkers.push(marker);
            });
        }
        
        // Filtrer par type de déchet
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Retirer la classe active de tous les boutons
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                // Ajouter la classe active au bouton cliqué
                this.classList.add('active');
                
                const filterType = this.getAttribute('data-type');
                addSignalements(filterType);
            });
        });
        
        // Géolocalisation de l'utilisateur
        function locateUser() {
            if (!navigator.geolocation) {
                alert("La géolocalisation n'est pas supportée par votre navigateur");
                return;
            }
            
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    
                    // Ajouter un marqueur pour la position de l'utilisateur
                    const userIcon = L.divIcon({
                        className: 'custom-icon',
                        html: '<div style="background-color: #9b59b6; width: 25px; height: 25px; border-radius: 50%; border: 3px solid white; display: flex; align-items: center; justify-content: center; font-size: 14px;">👤</div>',
                        iconSize: [31, 31]
                    });
                    
                    const userMarker = L.marker([userLat, userLng], { icon: userIcon })
                        .addTo(map)
                        .bindPopup("<strong>Votre position actuelle</strong>")
                        .openPopup();
                    
                    // Centrer la carte sur l'utilisateur
                    map.setView([userLat, userLng], 15);
                    
                    // Supprimer le marqueur après 10 secondes
                    setTimeout(() => {
                        map.removeLayer(userMarker);
                    }, 10000);
                },
                function(error) {
                    alert("Impossible d'obtenir votre position. Erreur: " + error.message);
                },
                {
                    enableHighAccuracy: true,
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }
        
        // Charger les signalements depuis le serveur (AJAX)
        function loadSignalementsFromServer() {
            fetch('api/get_signalements.php')
                .then(response => response.json())
                .then(data => {
                    // Traiter les données du serveur
                    console.log('Signalements chargés:', data);
                })
                .catch(error => {
                    console.error('Erreur lors du chargement des signalements:', error);
                });
        }
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            addSignalements();
            
            // Ajouter un contrôle de couches
            const baseLayers = {
                "OpenStreetMap": L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }),
                "Satellite": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                    attribution: '&copy; Esri'
                })
            };
            
            // Charger les données du serveur
            // loadSignalementsFromServer();
        });
        
        // Ajouter des contrôles de couches
        L.control.layers(baseLayers).addTo(map);
    </script>
</body>
</html>