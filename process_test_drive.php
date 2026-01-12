<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Collect form data
    $car_model = $conn->real_escape_string($_POST['car_model']);
    $customer_name = $conn->real_escape_string($_POST['customer_name']);
    $customer_phone = $conn->real_escape_string($_POST['customer_phone']);
    $preferred_date = $conn->real_escape_string($_POST['preferred_date']);
    $preferred_time = $conn->real_escape_string($_POST['preferred_time']);
    $notes = $conn->real_escape_string($_POST['notes']);
    
    // Insert into database
    $sql = "INSERT INTO test_drive_bookings (car_model, customer_name, customer_phone, preferred_date, preferred_time, notes, booking_date) 
            VALUES ('$car_model', '$customer_name', '$customer_phone', '$preferred_date', '$preferred_time', '$notes', NOW())";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>
            alert('Booking test drive berhasil!');
            window.location.href = 'test_drive.php';
        </script>";
    } else {
        echo "<script>
            alert('Error: " . $conn->error . "');
            window.history.back();
        </script>";
    }
    
    $conn->close();
} else {
    header('Location: test_drive.php');
    exit;
}
?>