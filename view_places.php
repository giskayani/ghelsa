<?php
session_start();
include 'db.php';


if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['success']) && $_GET['success'] == 1) {
    echo "<p style='color: green;'>Ulasan Anda telah berhasil disimpan!</p>";
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = $conn->prepare("SELECT * FROM places WHERE name LIKE :search OR description LIKE :search");
$query->bindValue(':search', "%$search%");
$query->execute();
$places = $query->fetchAll();
?>
 <a href="logout.php">Logout</a>

 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempat Wisata di Salatiga</title>
    <style>
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
    
        .logo img {
            max-width: 150px;
            height: auto;
        }
    
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #FAF5E9;
            color: #333;
        }
    
        .container {
            max-width: 600px;
            margin: 50px auto;
            background: #FFFFFF;
            padding: 20px 30px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            border: 2px solid #FFCC00;
            position: relative;
        }
    
        h1 {
            text-align: center;
            color: #009B4D;
            font-size: 26px;
            margin-bottom: 15px;
            font-weight: bold;
        }
    
        label {
            font-size: 14px;
            color: #333;
            display: block;
            margin-bottom: 5px;
            text-transform: capitalize;
        }
    
        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
            background: #FAF5E9;
            color: #333;
        }

        input[type="text"] {
            max-width: 400px;
            margin-right: 10px;
        }
    
        input[type="text"]:focus,
        textarea:focus {
            border-color: #009B4D;
            outline: none;
            background: #FFFDF6;
        }
    
        textarea {
            resize: none;
            height: 100px;
        }
    
        button {
        background: #009B4D;
        color: #FAF5E9;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        width: auto;
        margin-top: 10px;
        transition: background 0.3s ease-in-out, transform 0.2s ease-in-out;
    }
    
        button:hover {
            background: #007A3A;
            transform: translateY(-2px);
        }
    
        a {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #009B4D;
            font-size: 14px;
            text-align: center;
        }
    
        a:hover {
            text-decoration: underline;
        }
    
        .ornament-top-right {
            position: absolute;
            top: -50px;
            right: -50px;
            background: rgba(255, 204, 0, 0.2);
            width: 120px;
            height: 120px;
            border-radius: 50%;
            z-index: -1;
        }
    
        .ornament-bottom-left {
            position: absolute;
            bottom: -50px;
            left: -50px;
            background: rgba(255, 204, 0, 0.2);
            width: 120px;
            height: 120px;
            border-radius: 50%;
            z-index: -1;
        }
    </style>
    
    
</head>
<body>
    <h1>Tempat Wisata di Salatiga</h1>
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Cari tempat wisata..." value="<?= htmlspecialchars($search); ?>">
        <button type="submit">Cari</button>
    </form>
    <ul>
        <?php if (count($places) > 0): ?>
            <?php foreach ($places as $place): ?>
                <li>
                    <h3><?= htmlspecialchars($place['name']); ?></h3>
                    <p><?= htmlspecialchars($place['description']); ?></p>
                    <p><strong>Lokasi:</strong> <?= htmlspecialchars($place['location']); ?></p>
                    <?php if (!empty($place['photo'])): ?>
                        <img src="<?= htmlspecialchars($place['photo']); ?>" alt="<?= htmlspecialchars($place['name']); ?>">
                    <?php endif; ?>
                    <a href="rate_place.php?place_id=<?= $place['place_id']; ?>">Beri Rating & Ulasan</a> | 
                    <a href="directions.php?place_id=<?= $place['place_id']; ?>">Lihat Rute</a>
                </li>
            <?php endforeach; ?>
        <?php else: ?>
            <li class="no-places">Tidak ada tempat wisata yang ditemukan.</li>
        <?php endif; ?>
    </ul>
</body>
</html>


