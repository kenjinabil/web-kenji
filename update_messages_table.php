<?php
include 'config.php';

// Update messages table untuk support chat
$sql = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    admin_reply TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Messages table updated successfully!<br>";
} else {
    echo "❌ Error: " . mysqli_error($conn) . "<br>";
}

// Insert sample messages
$sample_messages = [
    "INSERT IGNORE INTO messages (user_id, name, email, phone, subject, message) VALUES 
    (1, 'Budi Santoso', 'budi@email.com', '081234567890', 'Informasi Toyota Veloz', 'Saya ingin informasi lengkap mengenai Toyota Veloz. Apakah ada diskon khusus?')",
    
    "INSERT IGNORE INTO messages (user_id, name, email, subject, message) VALUES 
    (1, 'Budi Santoso', 'budi@email.com', 'Test Drive', 'Saya ingin menjadwalkan test drive Toyota Fortuner. Kapan saja bisa?')"
];

foreach ($sample_messages as $query) {
    if (mysqli_query($conn, $query)) {
        echo "✅ Sample message inserted<br>";
    }
}

echo "<h3>🎉 Messages system updated!</h3>";
echo "<a href='messages.php'>Go to User Messages</a> | ";
echo "<a href='admin_messages.php'>Go to Admin Messages</a>";

mysqli_close($conn);
?>