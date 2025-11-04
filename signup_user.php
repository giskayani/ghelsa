<?php
include 'db.php'; //File db.php memuat detail koneksi ke database (misalnya, nama database, username, dan password). Ini memastikan program dapat berkomunikasi dengan database.

$message = ''; //Variabel ini digunakan untuk menampilkan pesan apakah pendaftaran berhasil atau gagal. message_type menentukan apakah pesan itu tipe sukses atau error.
$message_type = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Mengecek apakah data dikirim melalui metode POST (dikirim setelah pengguna menekan tombol submit).
    $username = $_POST['username'];
    $email = $_POST['email']; //Data seperti username, email, password, dan konfirmasi password diambil dari input pengguna.
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password']; //Memastikan password yang dimasukkan sama dengan konfirmasi password. Jika tidak sama, pesan error ditampilkan.

    if ($password !== $confirm_password) {
        $message = "Password dan konfirmasi password tidak cocok!";
        $message_type = "error";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT); //Password pengguna di-hash menggunakan fungsi password_hash. Ini melindungi password agar tidak tersimpan dalam bentuk asli di database.

        $query = $conn->prepare("INSERT INTO users (user_id, username, email, password_hash) VALUES (NULL, :username, :email, :password_hash)");
        //Query SQL digunakan untuk memasukkan data user ke tabel users. Fungsi bindParam mencegah serangan injeksi SQL dengan cara menggantikan placeholder :username, :email, dll. dengan nilai yang sesuai.
        $query->bindParam(':username', $username);
        $query->bindParam(':email', $email);
        $query->bindParam(':password_hash', $password_hash);

        if ($query->execute()) {
            $message = "Pendaftaran berhasil! Anda akan diarahkan ke halaman login.";
            $message_type = "success";
            header("refresh:3;url=login.php"); //Menampilkan pesan sukses dan mengarahkan pengguna ke halaman login setelah 3 detik.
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
    <title>Sign Up User</title>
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
        <h2>Sign Up sebagai User</h2>

        
        <?php if (!empty($message)): ?>
            <div class="dialog-box <?php echo htmlspecialchars($message_type); ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <label for="confirm_password">Konfirmasi Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
            <button type="submit">Sign Up</button>
        </form>
        <div class="links">
            <a href="login.php">Sudah punya akun? Login di sini.</a>
        </div>
    </div>
</body>
</html>