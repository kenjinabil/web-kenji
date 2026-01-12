<?php
session_start();
include 'config.php';

header('Content-Type: application/json');

// Require login before accessing car details
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'error' => 'Unauthorized',
        'message' => 'Silakan login untuk melihat detail mobil',
        'redirect' => 'login.php'
    ]);
    exit;
}

if (!isset($_GET['id'])) {
    echo json_encode(['error' => 'ID mobil tidak diberikan']);
    exit;
}

$car_id = intval($_GET['id']);
$sql = "SELECT * FROM cars WHERE id = $car_id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $car = mysqli_fetch_assoc($result);
    echo json_encode($car);
} else {
    echo json_encode(['error' => 'Mobil tidak ditemukan']);
}
?>