<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

$place = null;

if (isset($_GET['place_id'])) {
    $place_id = $_GET['place_id'];

    if (is_numeric($place_id)) {
        $query = $conn->prepare("SELECT * FROM places WHERE place_id = :place_id");
        $query->bindParam(':place_id', $place_id, PDO::PARAM_INT);
        $query->execute();
        $place = $query->fetch(); 
    }
}

if (!$place) {
    echo "Tempat tidak ditemukan!";
    exit;
}

$destinationLat = $place['latitude'];
$destinationLon = $place['longitude'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Directions to <?= htmlspecialchars($place['name']); ?></title>
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Arial', sans-serif;
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #009B4D;
            padding: 10px 20px;
            color: #FAF5E9;
            max-height: 50px;
        }

        .logo {
            height: 150px;
            width: auto;
        }

        .title {
            flex: 1;
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }

        .logout-btn {
            background-color: #FF0000;
            color: #FAF5E9;
            border: none;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .form-container {
            position: fixed;
            top: 80px;
            left: 20px;
            z-index: 1000;
            background-color: #FAF5E9;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            max-width: 300px;
            width: 90%;
        }

        .form-container label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #009B4D;
        }

        .form-container input {
            width: calc(100% - 16px);
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #009B4D;
            border-radius: 5px;
        }

        .form-container button {
            background-color: #009B4D;
            color: #FAF5E9;
            border: none;
            padding: 8px 16px;
            font-size: 14px;
            cursor: pointer;
            border-radius: 5px;
            transition: background-color 0.3s;
            width: 100%;
        }

        .form-container button:hover {
            background-color: #00793A;
        }

        #map {
            height: 100vh;
            width: 100vw;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1;
        }

        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            display: flex;           
            justify-content: center; 
            align-items: center;   
            padding: 8px;
            background-color: #009B4D;
            color: #FAF5E9;
            max-height: 30px;
            font-size: 14px;      
        }

        .leaflet-routing-container {
            background-color: #FAF5E9 !important;
            padding: 10px !important;
            margin: 10px !important;
            border-radius: 8px !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
            max-height: 400px !important;
            overflow-y: auto !important;
        }

        .leaflet-routing-alt {
            max-height: none !important;
        }

        .leaflet-routing-container h2,
        .leaflet-routing-container h3 {
            color: #009B4D !important;
        }

        .leaflet-routing-alt table {
            color: #333 !important;
        }

        .leaflet-popup-content-wrapper {
            background-color: #FAF5E9 !important;
            color: #009B4D !important;
        }

        .leaflet-popup-tip {
            background-color: #FAF5E9 !important;
        }
    </style>
</head>
<body>
    <header>
        <img src="logo ghelsa.png" alt="Logo Ghelsa" class="logo">
        <h1 class="title">Directions to <?= htmlspecialchars($place['name']); ?></h1>
        <button class="logout-btn" onclick="window.location.href='logout.php';">Logout</button>
    </header>

    <div class="form-container">
        <p><strong>Destination:</strong> <?= htmlspecialchars($place['location']); ?></p>
        <form id="direction-form">
            <label for="origin">Enter your starting point:</label>
            <input type="text" id="origin" placeholder="Enter your location" required>
            <button type="button" onclick="getDirections()">Get Directions</button>
        </form>
    </div>

    <div id="map"></div>

    <footer>
        <p>&copy; 2024 Ghelsa. All Rights Reserved.</p>
    </footer>

    <script>
        var map = L.map('map', {
            zoomControl: false 
        }).setView([-7.3312, 110.5083], 13);

        L.control.zoom({
            position: 'topright'
        }).addTo(map);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var routeControl;

        const destLat = <?= $destinationLat ?>;
        const destLon = <?= $destinationLon ?>;

        function getDirections() {
            const origin = document.getElementById('origin').value;

            if (routeControl) {
                routeControl.remove(); 
            }

            fetch(`https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(origin)}&format=json&addressdetails=1&limit=1&countrycodes=id`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const originLat = parseFloat(data[0].lat);
                        const originLon = parseFloat(data[0].lon);

                        var originMarker = L.marker([originLat, originLon]).addTo(map);
                        originMarker.bindPopup("<b>Origin: </b>" + origin).openPopup();

                        var destMarker = L.marker([destLat, destLon]).addTo(map);
                        destMarker.bindPopup("<b>Destination: </b>" + "<?= htmlspecialchars($place['name']); ?>").openPopup();

                        routeControl = L.Routing.control({
                            waypoints: [
                                L.latLng(originLat, originLon),
                                L.latLng(destLat, destLon)
                            ],
                            routeWhileDragging: true,
                            position: 'topright'
                        }).addTo(map);
                    } else {
                        alert('Origin not found! Periksa alamat.');
                    }
                })
                .catch(error => {
                    console.error('Error fetching origin location:', error);
                    alert('Error fetching origin location!');
                });
        }
    </script>
</body>
</html>