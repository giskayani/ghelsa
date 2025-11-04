<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $photo = $_POST['photo'];

    if (!is_numeric($latitude) || !is_numeric($longitude)) {
        $message = "Latitude dan Longitude harus berupa angka!";
        $message_type = 'error';
    } else {
        $query = $conn->prepare("INSERT INTO places (name, description, location, latitude, longitude, photo) 
                                 VALUES (:name, :description, :location, :latitude, :longitude, :photo)");
        $query->bindParam(':name', $name);
        $query->bindParam(':description', $description);
        $query->bindParam(':location', $location);
        $query->bindParam(':latitude', $latitude);
        $query->bindParam(':longitude', $longitude);
        $query->bindParam(':photo', $photo);

        if ($query->execute()) {
            $message = "Tempat wisata berhasil ditambahkan.";
            $message_type = 'success';
        } else {
            $message = "Gagal menambahkan tempat wisata.";
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Tempat Wisata</title>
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
        }

        h1 {
            text-align: center;
            color: #009B4D;
            font-size: 26px;
            margin-bottom: 15px;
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
            width: 100%;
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

        /* Notifikasi */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            width: 300px;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            font-size: 16px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .notification.success {
            background-color: #4CAF50;
        }

        .notification.error {
            background-color: #f44336;
        }

        .closebtn {
            font-size: 24px;
            font-weight: bold;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        .closebtn:hover {
            color: #ddd;
        }
    </style>
</head>
<body>
    <div class="logo">
        <img src="logo ghelsa.png" alt="Logo Tempat Wisata">
    </div>
    <div class="container">
        <h1>Tambah Tempat Wisata</h1>
        <form method="POST" action="">
            <label>Nama:</label>
            <input type="text" name="name" required>
            
            <label>Deskripsi:</label>
            <textarea name="description" required></textarea>
            
            <label>Lokasi (Alamat):</label>
            <input type="text" name="location" required>
            
            <label>Latitude:</label>
            <input type="text" name="latitude" required>
            
            <label>Longitude:</label>
            <input type="text" name="longitude" required>
            
            <label>Foto (URL):</label>
            <input type="text" name="photo">
            
            <button type="submit">Tambah</button>
        </form>
    </div>

    <?php if (!empty($message)) : ?>
        <div class="notification <?= $message_type; ?>">
            <span class="closebtn">&times;</span>
            <?= $message; ?>
        </div>
    <?php endif; ?>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const closebtn = document.querySelector(".closebtn");
            if (closebtn) {
                closebtn.addEventListener("click", function () {
                    window.location.href = "index_admin.php";
                });
            }
        });
    </script>
</body>
</html>
