<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = $conn->prepare("SELECT * FROM places WHERE name LIKE :search");
    $search = "%$search%";
    $query->bindParam(':search', $search);
    $query->execute();
    $places = $query->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Tempat Wisata</title>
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

        h1, h2 {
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

        input[type="text"] {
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

        input[type="text"]:focus {
            border-color: #009B4D;
            outline: none;
            background: #FFFDF6;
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
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #009B4D;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }

        .result {
            background: #FFF8E1;
            padding: 10px;
            margin-top: 20px;
            border-radius: 8px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .result p {
            margin-bottom: 10px;
            font-size: 16px;
            line-height: 1.5;
        }

        .result a {
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="logo">
    <img src="logo ghelsa.png" alt="Logo Tempat Wisata">
</div>

<div class="container">
    <h1>Cari Tempat Wisata</h1>
    <form method="GET" action="">
        <label>Cari Tempat Wisata:</label><br>
        <input type="text" name="search" required><br>
        <button type="submit">Cari</button>
    </form>

    <?php if (isset($places)) : ?>
        <h2>Hasil Pencarian:</h2>
        <?php foreach ($places as $place) : ?>
            <div class="result">
                <p>
                    <strong><?= htmlspecialchars($place['name']); ?></strong><br>
                    <?= htmlspecialchars($place['description']); ?><br>
                    <a href="update_place.php?place_id=<?= $place['place_id']; ?>">Edit</a> |
                    <a href="delete_place.php?place_id=<?= $place['place_id']; ?>">Hapus</a>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>

