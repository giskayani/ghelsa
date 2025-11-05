<?php
$host = 'localhost';
$dbname = 'ghelsa1';
$username = 'root';
$password = '';

try {
    
    $conn = new PDO("mysql:host=localhost;dbname=ghelsa1", "root", ""); 
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
} catch (PDOException $e) {
    echo "Koneksi gagal: " . $e->getMessage();
    exit;
}

?>
