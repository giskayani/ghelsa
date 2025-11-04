<?php
session_start();
include 'db.php';


if (isset($_SESSION['user']) && isset($_SESSION['role'])) {
    $role = $_SESSION['role'];
    $username = $_SESSION['user'];
} else {
    
    header("Location: login.php");
    exit;
}


if ($role === 'user') {
    $search = isset($_GET['search']) ? $_GET['search'] : '';
    $query = $conn->prepare("SELECT * FROM places WHERE name LIKE :search OR description LIKE :search");
    $query->bindValue(':search', "%$search%");
    $query->execute();
    $places = $query->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Website Ghelsa</title>
    <style>
        
     body {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background-color: #FAF5E9;
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
}


header {
    background-color: #009B4D;
    padding: 30px 0;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    max-height: 30px;
}

header img {
    height: 120px;
    max-width: 100%;
    margin-top: -40px;
    object-fit: contain=;
}

header h1 {
    color: #FAF5E9;
    margin: 0;
    font-size: 28px;
    text-align: center;
    margin-top: -80px;
}

.logout-btn {
    position: absolute;
    top: 30px;
    right: 20px;
    background-color: red;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

.logout-btn:hover {
    background-color: #FF4D4D;
}


.container {
    flex: 1;
    width: 90%;
    max-width: 1200px;
    margin: 180px auto 60px;
    padding: 20px;
    box-sizing: border-box;
    background-color: transparent;
}


form {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    max-width: 800px;
    margin: 20px auto;
    margin-bottom: 50px;
}

form input[type="text"] {
    flex: 1;
    padding: 12px;
    border: 2px solid #009B4D;
    border-radius: 8px;
    font-size: 16px;
    transition: border-color 0.3s ease;
}

form input[type="text"]:focus {
    outline: none;
    border-color: #FFCC00;
}

form button {
    padding: 12px 24px;
    background-color: #009B4D;
    color: #FAF5E9;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: background-color 0.3s ease;
}

form button:hover {
    background-color: #FFCC00;
    color: #333;
}


h2 {
    color: #009B4D;
    text-align: center;
    font-size: 32px;
    margin: 30px 0;
    margin-top: -50px;
}

ul {
    list-style: none;
    padding: 0;
    display: grid;
    gap: 30px;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
}

ul li {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
    display: flex;
    flex-direction: column;
}

ul li:hover {
    transform: translateY(-5px);
}

ul li img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.place-content {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.place-content h3 {
    color: #009B4D;
    margin: 0 0 10px 0;
    font-size: 20px;
}

.place-content p {
    margin: 0 0 15px 0;
    line-height: 1.6;
    color: #333;
}

.place-content a {
    display: inline-block;
    padding: 10px 20px;
    background-color: #009B4D;
    color: #FAF5E9;
    text-decoration: none;
    border-radius: 6px;
    font-weight: bold;
    margin-top: auto;
    text-align: center;
    transition: background-color 0.3s ease;
}

.place-content a:hover {
    background-color: #FFCC00;
    color: #333;
}


.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 2000;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background-color: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    max-width: 500px;
    width: 90%;
    text-align: center;
}

.modal-content h2 {
    color: #009B4D;
    margin-top: 0;
}

.modal-content button {
    padding: 12px 24px;
    background-color: #009B4D;
    color: #FAF5E9;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 20px;
    transition: background-color 0.3s ease;
}

.modal-content button:hover {
    background-color: #FFCC00;
    color: #333;
}


        
        .fullscreen-view {
            display: none;
            width: 100vw;
            height: 100vh;
            background-color: #FAF5E9;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            font-family: Arial, sans-serif;
            overflow-y: auto;
        }

        
        .fullscreen-view {
            display: none;
            width: 100vw;
            height: 100vh;
            background-color: #FAF5E9;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            font-family: Arial, sans-serif;
            overflow-y: auto;
            justify-content: center;
            align-items: center;
        }

       
        .green-box {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            width: 100%;
            background-color: #009B4D;
            padding: 30px 0;
            z-index: 1001;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .green-box img {
            height: 150px;
            position: absolute;
            object-fit: contain;
        }

        
        .fullscreen-view-content {
            margin-top: 120px;
            width: 90%;
            max-width: 900px;
            padding: 20px;
            text-align: center;
        }

        .fullscreen-view-content {
            margin-top: 120px;
            width: 90%;
            max-width: 900px;
            padding: 20px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 1;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center; 
            justify-content: center; 
        }

        .fullscreen-view-content h2 {
            color: #009B4D;
            font-size: 32px;
            margin: 20px 0;
            width: 100%;
        }
        footer {
            background-color: #009B4D;
            color: #FAF5E9;
            padding: 15px 0;
            text-align: center;
            width: 100%;
            position: fixed; 
            bottom: 0;
            left: 0;
            right: 0;
            margin: 0;
        }   

        footer p {
            text-align: center;
            background-color: #009B4D;
            color: #FAF5E9;
            padding: 10px;;
        }


        .fullscreen-view-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 20px 0;
            max-height: 500px;
            object-fit: contain; 
        }

        .fullscreen-view-content p {
            color: #333;
            line-height: 1.6;
            margin-bottom: 20px;
            width: 100%;
            text-align: center;
        }

        .fullscreen-view-content .location {
            color: #333;
            font-size: 1.2em;
            margin: 10px 0;
            width: 100%;
        }

        .fullscreen-view-content .rating,
        .fullscreen-view-content .reviews {
            margin-bottom: 20px;
            width: 100%;
        }

        .fullscreen-view-content .rating a,
        .fullscreen-view-content .reviews a {
            color: #009B4D;
            font-weight: bold;
            font-size: 18px;
            text-decoration: none;
            margin: 0 10px;
        }

        .fullscreen-view-content button {
            padding: 10px 20px;
            background-color: #009B4D;
            color: #FAF5E9;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px;
        }

        .fullscreen-view-content button:hover {
            background-color: #FFCC00;
            color: #333;
        }

        .button-container {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
            margin: 25px 0;
        }

        .action-button {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .route-btn {
            background-color: #009B4D;
            color: #FAF5E9;
        }

        .route-btn:hover {
            background-color: #00833f;
            transform: translateY(-2px);
        }

        .rate-btn {
            background-color: #FFCC00;
            color: #333;
        }

        .rate-btn:hover {
            background-color: #ffd633;
            transform: translateY(-2px);
        }

        .close-btn {
            background-color: #ff4d4d;
            color: #FAF5E9;
        }

        .close-btn:hover {
            background-color: #ff3333;
            transform: translateY(-2px);
        }

        .action-button svg {
            width: 20px;
            height: 20px;
        }

        
        .action-button::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            background-image: radial-gradient(circle, #fff 10%, transparent 10.01%);
            background-repeat: no-repeat;
            background-position: 50%;
            transform: scale(10, 10);
            opacity: 0;
            transition: transform .3s, opacity .5s;
        }

        .action-button:active::after {
            transform: scale(0, 0);
            opacity: .3;
            transition: 0s;
        }

        @media (max-width: 768px) {
            .button-container {
                flex-direction: column;
                align-items: stretch;
            }
            
            .action-button {
                width: 100%;
                justify-content: center;
            }
        }

       
footer {
    background-color: #009B4D;
    color: #FAF5E9;
    text-align: center;
    padding: 15px 0;
    width: 100%;
    position: fixed;
    bottom: -60px;
    transition: bottom 0.3s ease;
    z-index: 1000;
}

footer p {
    margin: 0;
}


@media (max-width: 768px) {
    header {
        padding: 15px 0;
    }

    header img {
        height: 80px;
    }

    header h1 {
        font-size: 24px;
    }

    .container {
        margin-top: 140px;
        width: 95%;
    }

    form {
        flex-direction: column;
    }

    form input[type="text"],
    form button {
        width: 100%;
    }

    .logout-btn {
        top: 10px;
        right: 10px;
        padding: 8px 16px;
        font-size: 14px;
    }

    ul {
        grid-template-columns: 1fr;
    }
}

@media (min-width: 769px) and (max-width: 1024px) {
    .container {
        width: 90%;
    }

    ul {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (min-width: 1025px) {
    ul {
        grid-template-columns: repeat(3, 1fr);
    }
}


@media (prefers-color-scheme: light) {
    body {
        background-color: #1a1a1a;
    }

    ul li {
        background-color: #2d2d2d;
    }

    .place-content h3 {
        color: #00b359;
    }

    .place-content p {
        color: #ffffff;
    }

    .modal-content {
        background-color: #2d2d2d;
        color: #ffffff;
    }

    form input[type="text"] {
        background-color: #2d2d2d;
        color: #ffffff;
        border-color: #009B4D;
    }
}
        
    </style>
</head>


<body>
    <header>
        <img src="logo%20ghelsa.png" alt="Ghelsa Logo">
        <h1>Selamat Datang di Website Ghelsa</h1>
        <a href="logout.php" class="logout-btn">Logout</a>
    </header>

    <div class="modal" id="welcomeModal">
    <div class="modal-content">
        <h2>Halo, <?= htmlspecialchars($username); ?>!</h2>
        <p>Anda login sebagai <strong><?= htmlspecialchars($role); ?></strong>.</p>
        <button onclick="closeModal()">Tutup</button>
    </div>
</div>

    
    <div class="container">
        <?php if ($role === 'admin'): ?>
            <h2>Fungsi Admin</h2>
            <ul>
                <li><a href="add_place.php">Tambah Tempat Wisata</a></li>
                <li><a href="search_place.php">Cari Tempat Wisata</a></li>
                <li><a href="history.php">Riwayat Login User</a></li>
            </ul>
        <?php elseif ($role === 'user'): ?>
            <h2>Tempat Wisata di Salatiga</h2>
            <form method="GET" action="">
                <input type="text" name="search" placeholder="Cari tempat wisata..." value="<?= htmlspecialchars($search); ?>">
                <button type="submit">Cari</button>
            </form>
            
<ul>
    <?php if (count($places) > 0): ?>
        <?php foreach ($places as $place): ?>
            <li>
                <?php if (!empty($place['photo'])): ?>
                    <img src="<?= htmlspecialchars($place['photo']); ?>" alt="<?= htmlspecialchars($place['name']); ?>">
                <?php endif; ?>
                <div class="place-content">
                    <h3><?= htmlspecialchars($place['name']); ?></h3>
                    <p><?= htmlspecialchars($place['description']); ?></p>
                    <p><strong>Lokasi:</strong> <?= htmlspecialchars($place['location']); ?></p>
                    <a href="#" onclick="showFullScreenView('<?= htmlspecialchars($place['name']); ?>', '<?= htmlspecialchars($place['description']); ?>', '<?= htmlspecialchars($place['location']); ?>', '<?= htmlspecialchars($place['photo']); ?>', <?= $place['place_id']; ?>)">Baca Selengkapnya</a>
                </div>
            </li>
        <?php endforeach; ?>
    <?php else: ?>
        <li>Tidak ada tempat wisata yang ditemukan.</li>
    <?php endif; ?>
</ul>
        <?php endif; ?>

        
<div id="fullscreenView" class="fullscreen-view">
   
    <div class="green-box">
        <img src="logo%20ghelsa.png" alt="Logo Ghelsa" class="fullscreen-logo">
    </div>

    
    <div class="fullscreen-view-content">
        <h2 id="placeName"></h2>
        <img id="placeImage" src="" alt="">
        <p id="placeDescription"></p>
        <p class="location" id="placeLocation"></p>

        
        <div class="button-container">
            <button class="action-button route-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                </svg>
                Lihat Rute
            </button>
            <button class="action-button rate-btn">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
                Beri Rating
            </button>
            <button class="action-button close-btn" onclick="closeFullscreenView()">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Tutup
            </button>
        </div>
        <div class="fullscreen-footer">
            <p>&copy; 2024 Ghelsa. All Rights Reserved.</p>
        </div>
    </div>
</div>
    <footer>
        <p>&copy; 2024 Ghelsa. All Rights Reserved.</p>
    </footer>

<script>
    window.onscroll = function() {
        const footer = document.querySelector('footer');
        
        
        if ((window.innerHeight + window.scrollY) >= document.documentElement.scrollHeight - 10) {
            
            footer.style.bottom = '0';
        } else {
            
            footer.style.bottom = '-60px';
        }
    };
    
function showModal() {
    const modal = document.getElementById('welcomeModal');
    modal.style.display = 'flex'; 
}


function closeModal() {
    const modal = document.getElementById('welcomeModal');
    modal.style.display = 'none'; 
}


window.onload = function() {
    showModal();
};


function showFullScreenView(name, description, location, photo, placeId) {
    
    document.getElementById('placeName').innerText = name;
    document.getElementById('placeDescription').innerText = description;
    document.getElementById('placeLocation').innerText = 'Lokasi: ' + location;
    document.getElementById('placeImage').src = photo;

    
    document.getElementById('fullscreenView').style.display = 'flex';

    
    document.querySelector('.route-btn').onclick = function() {
        window.location.href = 'directions.php?place_id=' + placeId;
    };

    document.querySelector('.rate-btn').onclick = function() {
        window.location.href = 'rate_place.php?place_id=' + placeId;
    };
}


function closeFullscreenView() {
    document.getElementById('fullscreenView').style.display = 'none';
}

</script>
</html>


