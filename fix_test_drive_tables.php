<?php
include 'config.php';

// Create test_drives table if not exists
$sql = "CREATE TABLE IF NOT EXISTS test_drives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Table test_drives created successfully<br>";
} else {
    echo "❌ Error creating test_drives table: " . mysqli_error($conn) . "<br>";
}

// Insert sample test drive data
$sample_data = [
    "INSERT IGNORE INTO test_drives (user_id, car_id, preferred_date, preferred_time, notes, status) VALUES 
    (1, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', 'Test drive di area kota', 'pending')",
    
    "INSERT IGNORE INTO test_drives (user_id, car_id, preferred_date, preferred_time, notes, status) VALUES 
    (1, 2, DATE_ADD(CURDATE(), INTERVAL 3 DAY), '14:00:00', 'Membawa keluarga', 'confirmed')"
];

foreach ($sample_data as $query) {
    if (mysqli_query($conn, $query)) {
        echo "✅ Sample test drive data inserted<br>";
    } else {
        echo "❌ Error inserting sample data: " . mysqli_error($conn) . "<br>";
    }
}

echo "<br>🎉 Test Drive system fixed successfully!<br>";
echo "<a href='test_drive.php' class='btn btn-primary'>Go to Test Drive</a>";

mysqli_close($conn);
?>