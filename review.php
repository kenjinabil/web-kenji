<?php
session_start();
include 'config.php';

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "Silakan login untuk memberikan review";
        header("Location: login.php");
        exit;
    }
    
    $user_id = $_SESSION['user_id'];
    $car_id = intval($_POST['car_id']);
    $rating = intval($_POST['rating']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    
    // Check if user already reviewed this car
    $check_sql = "SELECT id FROM reviews WHERE user_id = '$user_id' AND car_id = '$car_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) > 0) {
        $_SESSION['error'] = "Anda sudah memberikan review untuk mobil ini";
    } else {
        $sql = "INSERT INTO reviews (user_id, car_id, rating, comment, created_at) 
                VALUES ('$user_id', '$car_id', '$rating', '$comment', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Review berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($conn);
        }
    }
}

// Get reviews for a car
if (isset($_GET['car_id'])) {
    $car_id = intval($_GET['car_id']);
    $reviews_query = "SELECT r.*, u.username FROM reviews r 
                     JOIN users u ON r.user_id = u.id 
                     WHERE r.car_id = '$car_id' 
                     ORDER BY r.created_at DESC";
    $reviews_result = mysqli_query($conn, $reviews_query);
    $reviews = [];
    if ($reviews_result) {
        while ($row = mysqli_fetch_assoc($reviews_result)) {
            $reviews[] = $row;
        }
    }
    
    // Calculate average rating
    $avg_rating_query = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
                         FROM reviews WHERE car_id = '$car_id'";
    $avg_result = mysqli_query($conn, $avg_rating_query);
    $rating_data = mysqli_fetch_assoc($avg_result);
}
?>