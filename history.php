<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$query = $conn->prepare("SELECT * FROM users ORDER BY created_at DESC");
$query->execute();
$logins = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Login User</title>
    <style>
        
        body {
            font-family: Arial, sans-serif;
            background-color: #FAF5E9; 
            margin: 0;
            padding: 0;
            color: #333;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        
        header {
            background-color: #009B4D; 
            padding: 20px 0;
            margin-bottom: 20px;
            text-align: center; 
        }

        header img {
            height: 100px;
            margin: 0 auto;
            display: block;
        }

        header h1 {
            color: #FAF5E9; 
            margin: 10px 0 0;
            font-size: 28px; 
        }

       
        main {
            flex: 1;
            text-align: center;
        }

        
        h2 {
            color: #009B4D; 
            margin-bottom: 20px;
            font-size: 24px; 
        }

        
        table {
            width: 80%;
            margin: 0 auto 20px auto;
            border-collapse: collapse;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #FAF5E9; 
        }

        table th, table td {
            padding: 15px;
            border: 1px solid #ddd;
            text-align: center;
        }

        table th {
            background-color: #009B4D; 
            color: #FAF5E9; 
        }

        table tr:nth-child(even) {
            background-color: #FFFCF2; 
        }

        table tr:hover {
            background-color: #FFCC00; 
            color: #333;
        }

        
        footer {
            background-color: #009B4D; 
            padding: 10px 0;
            color: #FAF5E9; 
            font-size: 14px;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header>
        <img src="logo%20ghelsa.png" alt="Ghelsa Logo">
        <h1>Riwayat Login User</h1>
    </header>

    <main>
        <h2>Daftar Login</h2>
        <table>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Waktu Login</th>
            </tr>
            
            <?php foreach ($logins as $login) : ?>
            <tr>
                <td><?= htmlspecialchars($login['user_id']); ?></td>
                <td><?= htmlspecialchars($login['username']); ?></td>
                <td><?= htmlspecialchars($login['created_at']); ?></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </main>

    <footer>
        <p>&copy; 2024 Ghelsa. All rights reserved.</p>
    </footer>
</body>
</html>
