<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $vehicle_type = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $vehicle_number = mysqli_real_escape_string($conn, $_POST['vehicle_number']);
    $service_type = mysqli_real_escape_string($conn, $_POST['service_type']);
    $preferred_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);
    $preferred_time = mysqli_real_escape_string($conn, $_POST['preferred_time']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    
    $sql = "INSERT INTO service_bookings (user_id, vehicle_type, vehicle_number, service_type, preferred_date, preferred_time, notes, status, created_at) 
            VALUES ('$user_id', '$vehicle_type', '$vehicle_number', '$service_type', '$preferred_date', '$preferred_time', '$notes', 'pending', NOW())";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['success'] = "Booking service berhasil! Kami akan menghubungi Anda untuk konfirmasi.";
    } else {
        $_SESSION['error'] = "Error: " . mysqli_error($conn);
    }
}

// Get user's service history
$user_id = $_SESSION['user_id'];
$history_query = "SELECT * FROM service_bookings WHERE user_id = '$user_id' ORDER BY created_at DESC LIMIT 5";
$history_result = mysqli_query($conn, $history_query);
$service_history = [];
if ($history_result) {
    while ($row = mysqli_fetch_assoc($history_result)) {
        $service_history[] = $row;
    }
}
?>