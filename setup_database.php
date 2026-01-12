<?php
include 'config.php';

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS cars (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        available BOOLEAN DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS test_drive_bookings (
        id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        car_model VARCHAR(100) NOT NULL,
        customer_name VARCHAR(100) NOT NULL,
        customer_phone VARCHAR(20) NOT NULL,
        preferred_date DATE NOT NULL,
        preferred_time TIME NOT NULL,
        notes TEXT,
        status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
        booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully<br>";
    } else {
        echo "Error: " . $conn->error . "<br>";
    }
}

// Insert default cars
$cars = ["Toyota Veloz M/T Type", "Toyota Veloz CVT Type", "Inova", "Toyota Avanza", "Toyota Rush"];
foreach ($cars as $car) {
    $conn->query("INSERT IGNORE INTO cars (name) VALUES ('$car')");
}

echo "Database setup completed!<br>";
echo "<a href='test_drive.php'>Go to Test Drive</a><br>";
echo "<a href='admin_login.php'>Admin Login</a> (password: admin123)";

$conn->close();
?>