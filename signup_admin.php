<?php
include 'db.php'; //File db.php diimpor untuk menyambungkan ke database. Ini penting untuk melakukan operasi seperti memasukkan data.

$message = ''; 
$message_type = ''; //Variabel $message digunakan untuk menyimpan pesan (sukses/gagal), dan $message_type menentukan tipe pesan (success atau error).

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Mengecek apakah formulir dikirim menggunakan metode POST (biasanya saat pengguna mengklik tombol submit).
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    //Mengambil data dari input formulir seperti username, email, password, dan konfirmasi password.

    if ($password !== $confirm_password) { //Mengecek apakah password sama dengan konfirmasi password. Jika tidak cocok, ditampilkan pesan error.
        $message = "Password dan konfirmasi password tidak cocok!";
        $message_type = "error";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT); //Password di-hash untuk keamanan sehingga tidak disimpan dalam bentuk asli di database.

        $query = $conn->prepare("INSERT INTO admin (admin_id, username, email, password_hash) VALUES (NULL, :username, :email, :password_hash)");
        $query->bindParam(':username', $username); //Menggunakan query INSERT untuk menambahkan data admin ke tabel admin di database.
        $query->bindParam(':email', $email);
        $query->bindParam(':password_hash', $password_hash);

        if ($query->execute()) { //Jika query berhasil dijalankan, pesan sukses ditampilkan. Jika gagal, pesan error akan muncul.
            $message = "Pendaftaran berhasil sebagai Admin! Silakan login.";
            $message_type = "success";
            header("refresh:3;url=login.php"); 
        } else {
            $message = "Terjadi kesalahan. Pendaftaran gagal.";
            $message_type = "error";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #FAF5E9;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 400px;
            width: 100%;
            background-color: #FFFFFF;
            border: 1px solid #009B4D;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 100px;
            width: 100%;
            height: auto;
        }

        h2 {
            text-align: center;
            color: #009B4D;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            color: #009B4D;
            font-weight: bold;
        }

        input, button {
            width: 100%;
            padding: 12px;
            margin: 5px 0 15px;
            border: 1px solid #009B4D;
            border-radius: 5px;
            font-size: 16px;
        }

        input:focus {
            outline: none;
            border-color: #FFCC00;
            box-shadow: 0 0 5px #FFCC00;
        }

        button {
            background-color: #009B4D;
            color: #FFFFFF;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #007A3B;
        }

        .links {
            text-align: center;
            margin-top: 10px;
        }

        .links a {
            color: #FFCC00;
            text-decoration: none;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }

        
        .dialog-box {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
            font-size: 14px;
            font-weight: bold;
        }

        .dialog-box.success {
            background-color: #DFF2BF;
            color: #4F8A10;
        }

        .dialog-box.error {
            background-color: #FFBABA;
            color: #D8000C;
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }

            .logo img {
                max-width: 80px;
            }

            h2 {
                font-size: 1.5em;
            }

            input, button {
                font-size: 14px;
                padding: 10px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 10px;
            }

            .container {
                padding: 10px;
            }

            .logo img {
                max-width: 60px;
            }

            h2 {
                font-size: 1.2em;
            }

            input, button {
                font-size: 12px;
                padding: 8px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="logo ghelsa.png" alt="Ghelsa Logo">
        </div>
        <h2>Sign Up sebagai Admin</h2>

        <?php if (!empty($message)): ?>
            <div class="dialog-box <?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username:</label>
            <input type="text" name="username" required>
            <label>Email:</label>
            <input type="email" name="email" required>
            <label>Password:</label>
            <input type="password" name="password" required>
            <label>Konfirmasi Password:</label>
            <input type="password" name="confirm_password" required>
            <button type="submit">Sign Up</button>
        </form>
        <div class="links">
            <a href="login.php">Sudah punya akun? Login di sini.</a>
        </div>
    </div>
</body>
</html>

