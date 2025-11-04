<?php
session_start(); //Menginisialisasi session untuk menyimpan informasi pengguna yang berhasil login.
include 'db.php';

$errorMessage = ''; //Digunakan untuk menampilkan pesan error jika login gagal.

if ($_SERVER['REQUEST_METHOD'] === 'POST') { //Mengecek apakah halaman ini menerima permintaan POST (form dikirim).
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    //Mengambil data yang dimasukkan pengguna di form: username, password, dan role.
    try {
        if ($role === 'user') {
            $query = $conn->prepare("SELECT * FROM users WHERE username = :username");
        } elseif ($role === 'admin') {
            $query = $conn->prepare("SELECT * FROM admin WHERE username = :username");
        } else {
            $errorMessage = "Role tidak valid.";
            //Menentukan tabel yang akan diakses berdasarkan role (user atau admin).
        }

        if (empty($errorMessage)) {
            $query->bindParam(':username', $username); //bindparam digunakan untuk mencegah sql injection
            $query->execute();
            $user = $query->fetch();
            //password_verify digunakan untuk membandingkan password yang dimasukkan dengan hash yang ada di database, Jika cocok, data pengguna disimpan di session.
            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user'] = $user['username'];
                $_SESSION['role'] = $role;

                //pengalihan halaman berdasarkan role
                if ($role === 'user') {
                    $_SESSION['user_id'] = $user['user_id'];
                    header("Location: index.php");
                    exit;
                } elseif ($role === 'admin') {
                    $_SESSION['admin'] = $user['username'];
                    header("Location: index_admin.php");
                    exit;
                }
            } else {
                //Jika username/password salah atau terjadi error, pesan error akan disimpan di $errorMessage.
                $errorMessage = "Username atau password salah!";
            }
        }
    } catch (PDOException $e) { //PHP PDOException adalah pengecualian saat dijalankan yang terjadi saat terjadi kesalahan saat menggunakan kelas PDO (PHP Data Objects) atau ekstensi terkaitnya . Misalnya, pengecualian ini dapat terjadi saat menangani koneksi atau kueri basis data.
        $errorMessage = "Terjadi kesalahan pada server: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            background-color: #FAF5E9;
            font-family: Arial, sans-serif;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            max-width: 400px;
            width: 100%;
            background-color: #FFFFFF;
            border: 1px solid #009B4D;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 100px;
            height: auto;
        }

        h2 {
            text-align: center;
            color: #009B4D;
            font-size: 1.8em;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #009B4D;
        }

        input, select {
            width: calc(100% - 20px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #009B4D;
            border-radius: 5px;
            font-size: 1em;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #FFCC00;
            box-shadow: 0 0 5px #FFCC00;
        }

        button {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #009B4D;
            color: white;
            font-size: 1em;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background-color: #007A3B;
        }

        .dialog-box {
            display: none;
            background-color: #FF0000;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1em;
        }

        .dialog-box.show {
            display: block;
        }

        .links {
            text-align: center;
            margin-top: 15px;
        }

        .links a {
            text-decoration: none;
            color: #FFCC00;
            font-weight: bold;
        }

        .links a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            body {
                padding: 10px; 
            }

            .container {
                padding: 15px;
            }

            h2 {
                font-size: 1.5em;
            }

            input, select, button {
                font-size: 14px;
                padding: 10px;
            }

            button {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (!empty($errorMessage)): ?>
            <div class="dialog-box show">
                <?php echo htmlspecialchars($errorMessage); ?>
            </div>
        <?php endif; ?>

        <div class="logo">
            <img src="logo ghelsa.png" alt="Logo Ghelsa">
        </div>
        <h2>Login</h2>
        <form method="POST" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Masukkan username" required>
            
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="user">User</option>
                <option value="admin">Admin</option>
            </select>
            
            <button type="submit">Login</button>
        </form>
        <div class="links">
            <a href="signup_user.php">Daftar sebagai User</a> | 
            <a href="signup_admin.php">Daftar sebagai Admin</a>
        </div>
    </div>
</body>
</html>
