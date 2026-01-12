<?php
session_start();
include 'config.php';

if ($_POST['contact_submit']) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO messages (name, email, phone, subject, message) VALUES ('$name', '$email', '$phone', '$subject', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['contact_success'] = "Pesan berhasil dikirim!";
    } else {
        $_SESSION['contact_error'] = "Error: " . mysqli_error($conn);
    }
    
    header("Location: dashboard.php#kontak");
    exit;
}
?>