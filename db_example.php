<?php
$host = 'localhost';
$dbname = 'ghelsa1';
$username = 'root';
$password = ''; // <-- Put your database password here (for local use only)

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    exit;
}
?>