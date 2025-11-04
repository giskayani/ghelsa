<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['place_id'])) {
    $place_id = $_GET['place_id'];

    if (is_numeric($place_id)) {
        try {
            $query = $conn->prepare("DELETE FROM places WHERE place_id = :place_id");
            $query->bindParam(':place_id', $place_id, PDO::PARAM_INT);
            $query->execute();
        } catch (PDOException $e) {
        }
    }
}

header("Location: index_admin.php");
exit;
?>
