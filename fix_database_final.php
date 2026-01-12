<?php
include 'config.php';

echo "<h2>🛠️ MEMPERBAIKI DATABASE MESSAGES</h2>";

// Hapus tabel messages jika ada
echo "1. Menghapus tabel messages lama...<br>";
mysqli_query($conn, "DROP TABLE IF EXISTS messages");

// Buat tabel messages yang baru dan benar
echo "2. Membuat tabel messages baru...<br>";
$sql = "CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    admin_reply TEXT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Tabel messages berhasil dibuat!<br>";
} else {
    echo "❌ Error: " . mysqli_error($conn) . "<br>";
    exit;
}

// Insert data sample
echo "3. Menambahkan data sample...<br>";
$sample_data = [
    "INSERT INTO messages (name, email, phone, subject, message, status) VALUES 
    ('Budi Santoso', 'budi@email.com', '08123456789', 'Informasi Mobil', 'Saya mau tanya tentang Toyota Avanza', 'unread')",
    
    "INSERT INTO messages (name, email, phone, subject, message, status, admin_reply) VALUES 
    ('Sari Wijaya', 'sari@email.com', '08198765432', 'Test Drive', 'Saya ingin test drive Toyota Fortuner', 'replied', 'Terima kasih, kami akan hubungi Anda untuk jadwal test drive.')",
    
    "INSERT INTO messages (name, email, phone, subject, message, status) VALUES 
    ('Ahmad Rizki', 'ahmad@email.com', '08111222333', 'Harga', 'Berapa harga Toyota Veloz?', 'read')"
];

foreach ($sample_data as $query) {
    if (mysqli_query($conn, $query)) {
        echo "✅ Data sample ditambahkan<br>";
    }
}

echo "<h3>🎉 SELESAI! Database sudah diperbaiki.</h3>";
echo "<p><a href='admin_messages_simple.php' style='color: blue;'>→ TEST ADMIN MESSAGES</a></p>";
echo "<p><a href='messages_simple.php' style='color: blue;'>→ TEST USER MESSAGES</a></p>";
?>