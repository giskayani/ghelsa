<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$place = null;

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['place_id'])) {
    $place_id = $_GET['place_id'];

    if (empty($place_id)) {
        die("place_id tidak ditemukan dalam URL.");
    }

    try {
        $query = $conn->prepare("SELECT * FROM places WHERE place_id = :place_id");
        $query->bindParam(':place_id', $place_id, PDO::PARAM_INT);

        if ($query->execute()) {
            $place = $query->fetch(PDO::FETCH_ASSOC);
            if (!$place) {
                die("Tempat wisata dengan place_id $place_id tidak ditemukan.");
            }
        } else {
            die("Gagal menjalankan query SQL.");
        }
    } catch (PDOException $e) {
        die("Kesalahan: " . $e->getMessage());
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    die("Parameter place_id tidak ada.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $place_id = $_POST['place_id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $photo = $_POST['photo'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    if (empty($place_id) || empty($name) || empty($description) || empty($location) || empty($latitude) || empty($longitude)) {
        die("Semua data wajib diisi.");
    }

    try {
        $query = $conn->prepare("UPDATE places 
                                 SET name = :name, description = :description, location = :location, photo = :photo, latitude = :latitude, longitude = :longitude
                                 WHERE place_id = :place_id");

        $query->bindParam(':place_id', $place_id, PDO::PARAM_INT);
        $query->bindParam(':name', $name);
        $query->bindParam(':description', $description);
        $query->bindParam(':location', $location);
        $query->bindParam(':photo', $photo);
        $query->bindParam(':latitude', $latitude);
        $query->bindParam(':longitude', $longitude);

        if ($query->execute()) {
           
            $_SESSION['message'] = "Tempat wisata berhasil diperbarui.";
            $_SESSION['message_type'] = "success";

            header("Location: " . $_SERVER['PHP_SELF'] . "?place_id=" . $place_id);
            exit;
        } else {
            $_SESSION['message'] = "Gagal memperbarui tempat wisata.";
            $_SESSION['message_type'] = "error";
            header("Location: " . $_SERVER['PHP_SELF'] . "?place_id=" . $place_id);
            exit;
        }
    } catch (PDOException $e) {
        die("Kesalahan: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perbarui Tempat Wisata</title>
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
        @media (max-width: 1024px) {
    .container {
        padding: 15px 20px;
    }

    h1 {
        font-size: 22px;
    }

    label, input[type="text"], textarea {
        font-size: 13px;
    }

    button {
        font-size: 14px;
    }
}

@media (max-width: 768px) {
    .container {
        width: 90%;
        margin: 20px auto;
    }

    h1 {
        font-size: 20px;
    }

    label, input[type="text"], textarea {
        font-size: 12px;
    }

    button {
        font-size: 15px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 10px 15px;
    }

    h1 {
        font-size: 18px;
    }

    label, input[type="text"], textarea {
        font-size: 11px;
    }

    button {
        font-size: 14px;
    }
}

        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #28a745;
            color: white;
            padding: 15px;
            border-radius: 8px;
            font-weight: bold;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification.error {
            background-color: #dc3545;
        }

        .notification .close-btn {
            background: transparent;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .notification .close-btn:hover {
            color: #f1f1f1;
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
<div class="logo">
    <img src="logo ghelsa.png" alt="Logo Tempat Wisata">
</div>
<div class="container">
    <?php if (isset($_SESSION['message'])): ?>
        <div class="notification <?= $_SESSION['message_type']; ?>">
            <?= $_SESSION['message']; ?>
            <form action="index_admin.php" method="get">
                <button type="submit" class="close-btn">×</button>
            </form>
            <?php unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($place)) : ?>
        <h1>Perbarui Tempat Wisata</h1>
        <form method="POST" action="">
            <input type="hidden" name="place_id" value="<?= htmlspecialchars($place['place_id']); ?>">
            <label>Nama Tempat Wisata:</label>
            <input type="text" name="name" value="<?= htmlspecialchars($place['name']); ?>" required>

            <label>Deskripsi:</label>
            <textarea name="description" required><?= htmlspecialchars($place['description']); ?></textarea>

            <label>Lokasi:</label>
            <input type="text" name="location" value="<?= htmlspecialchars($place['location']); ?>" required>

            <label>URL Foto:</label>
            <input type="text" name="photo" value="<?= htmlspecialchars($place['photo']); ?>">

            <label>Latitude:</label>
            <input type="text" name="latitude" value="<?= htmlspecialchars($place['latitude']); ?>" required>

            <label>Longitude:</label>
            <input type="text" name="longitude" value="<?= htmlspecialchars($place['longitude']); ?>" required>

            <button type="submit">Perbarui</button>
        </form>
    <?php else : ?>
        <div class="error">Data tidak ditemukan.</div>
    <?php endif; ?>
</div>

<div class="ornament-top-right"></div>
<div class="ornament-bottom-left"></div>
</body>
</html>