<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

$user_id = $_SESSION['user_id'];

// Add to wishlist
if (isset($_GET['add_to_wishlist'])) {
    $car_id = intval($_GET['add_to_wishlist']);
    
    $check_sql = "SELECT id FROM wishlist WHERE user_id = '$user_id' AND car_id = '$car_id'";
    $check_result = mysqli_query($conn, $check_sql);
    
    if (mysqli_num_rows($check_result) == 0) {
        $sql = "INSERT INTO wishlist (user_id, car_id, created_at) VALUES ('$user_id', '$car_id', NOW())";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Mobil berhasil ditambahkan ke wishlist!";
        }
    } else {
        $_SESSION['error'] = "Mobil sudah ada di wishlist!";
    }
}

// Remove from wishlist
if (isset($_GET['remove_from_wishlist'])) {
    $car_id = intval($_GET['remove_from_wishlist']);
    $sql = "DELETE FROM wishlist WHERE user_id = '$user_id' AND car_id = '$car_id'";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Mobil berhasil dihapus dari wishlist!";
    }
}

// Get user's wishlist
$wishlist_query = "SELECT w.*, c.name, c.type, c.price, c.image_path 
                  FROM wishlist w 
                  JOIN cars c ON w.car_id = c.id 
                  WHERE w.user_id = '$user_id' 
                  ORDER BY w.created_at DESC";
$wishlist_result = mysqli_query($conn, $wishlist_query);
$wishlist_items = [];
if ($wishlist_result) {
    while ($row = mysqli_fetch_assoc($wishlist_result)) {
        $wishlist_items[] = $row;
    }
}
?>