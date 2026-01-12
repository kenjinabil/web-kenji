<?php
session_start();
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['contact_submit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    // Get user_id if logged in
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'NULL';
    
    // Check if user_id column exists
    $check_column = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'user_id'");
    if (mysqli_num_rows($check_column) > 0) {
        // Kolom user_id ada
        $sql = "INSERT INTO messages (user_id, name, email, phone, subject, message, created_at) 
                VALUES ($user_id, '$name', '$email', '$phone', '$subject', '$message', NOW())";
    } else {
        // Kolom user_id tidak ada
        $sql = "INSERT INTO messages (name, email, phone, subject, message, created_at) 
                VALUES ('$name', '$email', '$phone', '$subject', '$message', NOW())";
    }
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['contact_success'] = "Pesan berhasil dikirim! Kami akan membalas segera.";
    } else {
        $_SESSION['contact_error'] = "Error: " . mysqli_error($conn);
    }
    
    header("Location: dashboard.php#kontak");
    exit;
}
?>