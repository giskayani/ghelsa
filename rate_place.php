<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['place_id']) || !is_numeric($_GET['place_id'])) {
    echo "ID tempat tidak valid atau tidak ditemukan.";
    exit;
}

$place_id = $_GET['place_id'];
$user_id = $_SESSION['user_id'];

$query = $conn->prepare("SELECT * FROM places WHERE place_id = :place_id");
$query->bindParam(':place_id', $place_id, PDO::PARAM_INT);
$query->execute();
$place = $query->fetch();

if (!$place) {
    echo "Tempat tidak ditemukan.";
    exit;
}

$reviewQuery = $conn->prepare("SELECT * FROM reviews WHERE user_id = :user_id AND place_id = :place_id");
$reviewQuery->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$reviewQuery->bindParam(':place_id', $place_id, PDO::PARAM_INT);
$reviewQuery->execute();
$existingReview = $reviewQuery->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = $_POST['rating'];
    $comment = $_POST['review'];

    if ($existingReview) {
        $updateQuery = $conn->prepare("UPDATE reviews SET rating = :rating, comment = :comment WHERE user_id = :user_id AND place_id = :place_id");
        $updateQuery->bindParam(':rating', $rating, PDO::PARAM_INT);
        $updateQuery->bindParam(':comment', $comment, PDO::PARAM_STR);
        $updateQuery->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $updateQuery->bindParam(':place_id', $place_id, PDO::PARAM_INT);

        if ($updateQuery->execute()) {
            echo '<script>window.onload = function() { showSuccessAnimation("Ulasan berhasil diperbarui!"); }</script>';
        } else {
            echo '<script>alert("Gagal memperbarui ulasan.");</script>';
        }
    } else {
        $insertQuery = $conn->prepare("INSERT INTO reviews (user_id, place_id, rating, comment) VALUES (:user_id, :place_id, :rating, :comment)");
        $insertQuery->bindParam(':user_id', $user_id);
        $insertQuery->bindParam(':place_id', $place_id);
        $insertQuery->bindParam(':rating', $rating);
        $insertQuery->bindParam(':comment', $comment);

        if ($insertQuery->execute()) {
            echo '<script>window.onload = function() { showSuccessAnimation("Ulasan berhasil disimpan!"); }</script>';
        } else {
            echo '<script>alert("Gagal menyimpan ulasan.");</script>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beri Rating & Ulasan</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
         body, html {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-color: #FAF5E9;
            color: #009B4D;
            height: 100%;
            display: flex;
            flex-direction: column;
        }


        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #009B4D;
            color: #FAF5E9;
            padding: 20px;
            max-height: 30px;
        }


        .logo {
            height: 150px;
            width: auto;  

        }


        .logout-btn {
            background-color: #FF0000;
            color: #FAF5E9;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }


        .main-content {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }


        .review-box {
            background-color: #FFFFFF;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }


        h2 {
            color: #009B4D;
        }


        .stars {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }


        .stars span {
            font-size: 40px;
            color: #FFCC00;
            cursor: pointer;
        }


        .stars span.inactive {
            color: #ddd;
        }


        textarea {
            width: 100%;
            height: 100px;
            border: 1px solid #009B4D;
            border-radius: 5px;
            margin-bottom: 20px;
            padding: 10px;
        }


        .submit-btn {
            background-color: #009B4D;
            color: #FAF5E9;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
        }


        .footer {
            text-align: center;
            background-color: #009B4D;
            color: #FAF5E9;
            padding: 10px;
        }


        .success-animation {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(0, 155, 77, 0.9);
            color: white;
            padding: 20px 40px;
            border-radius: 10px;
            display: none;
            z-index: 1000;
            animation: fadeInOut 2.5s ease-in-out;
        }


        .success-animation .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            margin: 0 auto 15px auto;
            position: relative;
        }


        .success-animation .checkmark::after {
    content: '';
    box-sizing: border-box;
    animation: checkmark 0.8s ease-in-out forwards;
    position: absolute;
    top: 40%;
    left: 50%;
    height: 30px;
    width: 15px;
    border-right: 4px solid #FAF5E9;
    border-bottom: 4px solid #FAF5E9;
    transform: rotate(45deg);
    transform-origin: left top;
    opacity: 1;
}




        .ok-btn {
            background-color: #FAF5E9;
            color: #009B4D;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: bold;
            margin-top: 20px;
            margin-left: 60px;
        }


        @keyframes fadeInOut {
            0% { opacity: 0; transform: translate(-50%, -50%) scale(0.7); }
            15% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            85% { opacity: 1; transform: translate(-50%, -50%) scale(1); }
            100% { opacity: 0; transform: translate(-50%, -50%) scale(0.7); }
        }


        @keyframes checkmark {
    0% {
        width: 0;
        height: 0;
        opacity: 0;
    }
    50% {
        width: 15px;
        height: 0;
        opacity: 1;
    }
    100% {
        width: 15px;
        height: 30px;
        opacity: 1;
    }
}

    </style>
</head>
<body>
    <header class="header">
        <img src="logo ghelsa.png" alt="Logo Ghelsa" class="logo">
        <button class="logout-btn" onclick="window.location.href='logout.php';">Logout</button>
    </header>

    <main class="main-content">
        <div class="review-box">
            <h2><?= htmlspecialchars($place['name']); ?></h2>
            <form method="POST">
                <div class="stars">
                    <span class="star" data-value="1">★</span>
                    <span class="star" data-value="2">★</span>
                    <span class="star" data-value="3">★</span>
                    <span class="star" data-value="4">★</span>
                    <span class="star" data-value="5">★</span>
                </div>
                <input type="hidden" name="rating" id="rating" value="<?= $existingReview ? htmlspecialchars($existingReview['rating']) : ''; ?>" required>
                <textarea name="review" placeholder="Tulis ulasan Anda..."><?= $existingReview ? htmlspecialchars($existingReview['comment']) : ''; ?></textarea>
                <button type="submit" class="submit-btn">Kirim</button>
            </form>
        </div>
    </main>

    <div id="overlay"></div>
    <div class="success-animation" id="successAnimation">
        <div class="checkmark"></div>
        <div class="message"></div>
        <button class="ok-btn" onclick="redirectToIndex()">OK</button>
    </div>

    <footer class="footer">
        &copy; 2024 Ghelsa
    </footer>

    <script>
        function initializeExistingRating() {
            const ratingInput = document.getElementById('rating');
            if (ratingInput.value) {
                const rating = parseInt(ratingInput.value);
                updateStars(rating);
            }
        }

        function updateStars(value) {
            document.querySelectorAll('.star').forEach(s => {
                s.classList.add('inactive');
                if (s.dataset.value <= value) {
                    s.classList.remove('inactive');
                }
            });
            document.getElementById('rating').value = value;
        }

        document.querySelectorAll('.star').forEach(star => {
            star.addEventListener('click', function() {
                const value = this.dataset.value;
                updateStars(value);
            });

            star.addEventListener('mouseover', function() {
                const value = this.dataset.value;
                document.querySelectorAll('.star').forEach(s => {
                    s.classList.add('inactive');
                    if (s.dataset.value <= value) {
                        s.classList.remove('inactive');
                    }
                });
            });

            star.addEventListener('mouseout', function() {
                const currentRating = document.getElementById('rating').value;
                if (currentRating) {
                    updateStars(currentRating);
                } else {
                    document.querySelectorAll('.star').forEach(s => {
                        s.classList.add('inactive');
                    });
                }
            });
        });

        document.addEventListener('DOMContentLoaded', initializeExistingRating);

        function showSuccessAnimation(message) {
            const overlay = document.getElementById('overlay');
            const successAnimation = document.getElementById('successAnimation');
            const messageDiv = successAnimation.querySelector('.message');
            
            messageDiv.textContent = message;
            overlay.style.display = 'block';
            successAnimation.style.display = 'block';
        }

        function redirectToIndex() {
            window.location.href = 'index.php';
        }
    </script>
</body>
</html>