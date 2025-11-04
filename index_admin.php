<?php
session_start(); //Menginisialisasi session. Digunakan untuk mengecek apakah pengguna yang login adalah admin.
include 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
    //Memastikan hanya pengguna dengan role admin yang dapat mengakses halaman ini. Jika tidak, pengguna diarahkan ke halaman login.
}

$query = $conn->query("SELECT * FROM places");
$places = $query->fetchAll(PDO::FETCH_ASSOC);
//Mengambil data tempat wisata dari tabel places di database.
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        :root {
            --primary-color: #009B4D;
            --secondary-color: #FFCC00;
            --danger-color: #FF0000;
            --background-color: #FAF5E9;
            --white: #FFFFFF;
            --gray: #ddd;
            --spacing-sm: clamp(8px, 1vw, 12px);
            --spacing-md: clamp(16px, 2vw, 24px);
            --spacing-lg: clamp(24px, 3vw, 32px);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--background-color);
            font-family: Arial, sans-serif;
            min-height: 100vh;
            padding: var(--spacing-sm);
        }

        .container {
            width: min(95%, 1200px);
            margin: 0 auto;
            background-color: var(--white);
            border-radius: 10px;
            padding: var(--spacing-md);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: var(--spacing-md);
            padding-bottom: var(--spacing-md);
            border-bottom: 1px solid var(--gray);
        }

        .logo img {
            width: clamp(80px, 15vw, 150px);
            height: auto;
        }

        .nav-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: var(--spacing-sm);
            margin: var(--spacing-lg) 0;
            list-style: none;
        }

        .nav-buttons li a {
            display: block;
            text-decoration: none;
            background-color: var(--secondary-color);
            color: black;
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 5px;
            text-align: center;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .nav-buttons li a:hover {
            background-color: #FFB800;
        }

        .logout a {
            display: inline-block;
            text-decoration: none;
            background-color: var(--danger-color);
            color: var(--white);
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }

        .logout a:hover {
            background-color: #D00000;
        }

        .content-section {
            margin-top: var(--spacing-lg);
        }

        h2 {
            color: var(--primary-color);
            text-align: center;
            margin-bottom: var(--spacing-md);
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
        }

        .table-wrapper {
            overflow-x: auto;
            margin: 0 -10px;
            padding: 0 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: var(--spacing-md);
            font-size: clamp(14px, 1.5vw, 16px);
        }

        th, td {
            padding: var(--spacing-sm);
            text-align: left;
            border: 1px solid var(--gray);
        }

        th {
            background-color: var(--primary-color);
            color: var(--white);
            white-space: nowrap;
        }

        td {
            background-color: var(--white);
        }

        .action-buttons {
            display: flex;
            gap: var(--spacing-sm);
            flex-wrap: wrap;
        }

        .action-buttons a {
            color: var(--primary-color);
            text-decoration: none;
            padding: 4px 8px;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .action-buttons a:hover {
            color: var(--secondary-color);
        }

        .modal {
            display: flex;
            justify-content: center;
            align-items: center;
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            padding: var(--spacing-md);
        }

        .modal-content {
            background-color: var(--white);
            padding: var(--spacing-lg);
            border-radius: 10px;
            width: min(90%, 400px);
            text-align: center;
        }

        .modal-content h1 {
            color: var(--primary-color);
            margin-bottom: var(--spacing-md);
            font-size: clamp(1.2rem, 2.5vw, 1.5rem);
        }

        .modal-content button {
            background-color: var(--secondary-color);
            border: none;
            padding: var(--spacing-sm) var(--spacing-md);
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .modal-content button:hover {
            background-color: #FFB800;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
            }

            .logout {
                width: 100%;
                text-align: center;
            }

            .hide-mobile {
                display: none;
            }
        }

        @media (max-width: 480px) {
            table {
                font-size: 14px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons a {
                text-align: center;
                padding: 8px;
                background-color: #f5f5f5;
            }
        }
    </style>
</head>
<body>
    <div class="modal" id="welcomeModal">
        <div class="modal-content">
            <h1>Selamat Datang, Admin!</h1>
            <button onclick="closeModal()">Tutup</button>
        </div>
    </div>

    <div class="container">
        <div class="header">
            <div class="logo">
                <img src="logo ghelsa.png" alt="Ghelsa Logo">
            </div>
            <div class="logout">
                <a href="logout.php">Logout</a>
            </div>
        </div>

        <ul class="nav-buttons">
            <li><a href="add_place.php">Tambah Tempat Wisata</a></li>
            <li><a href="search_place.php">Cari Tempat Wisata</a></li>
            <li><a href="history.php">Lihat History User</a></li>
        </ul>

        <div class="content-section">
            <h2>Daftar Tempat Wisata</h2>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Deskripsi</th>
                            <th>Lokasi</th>
                            <th class="hide-mobile">Latitude</th>
                            <th class="hide-mobile">Longitude</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($places as $place): ?>
                        <tr>
                            <td><?= htmlspecialchars($place['name']); ?></td>
                            <td><?= htmlspecialchars($place['description']); ?></td>
                            <td><?= htmlspecialchars($place['location']); ?></td>
                            <td class="hide-mobile"><?= htmlspecialchars($place['latitude']); ?></td>
                            <td class="hide-mobile"><?= htmlspecialchars($place['longitude']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="update_place.php?place_id=<?= $place['place_id']; ?>">Update</a>
                                    <a href="delete_place.php?place_id=<?= $place['place_id']; ?>" 
                                       onclick="return confirm('Apakah Anda yakin ingin menghapus tempat ini?')">Hapus</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function closeModal() {
            document.getElementById('welcomeModal').style.display = 'none';
            //Saat tombol "Tutup" pada modal ditekan, modal akan disembunyikan dengan mengubah properti display menjadi none.
        }
    </script>
</body>
</html>
