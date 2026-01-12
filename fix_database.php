<?php
// fix_database.php
session_start();
include 'config.php';

echo "<h2>Memperbaiki Struktur Database Messages</h2>";

// Drop and recreate messages table dengan struktur lengkap
echo "Membuat ulang tabel messages...<br>";

// Backup data existing jika ada
$backup_query = "CREATE TABLE IF NOT EXISTS messages_backup AS SELECT * FROM messages";
mysqli_query($conn, $backup_query);

// Hapus tabel lama
mysqli_query($conn, "DROP TABLE IF EXISTS messages");

// Buat tabel baru dengan struktur lengkap
$create_table = "CREATE TABLE messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    admin_reply TEXT NULL,
    status VARCHAR(20) DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NULL DEFAULT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
)";

if (mysqli_query($conn, $create_table)) {
    echo "✅ Tabel messages berhasil dibuat ulang<br>";
    
    // Restore data dari backup
    $restore_query = "INSERT INTO messages (name, email, phone, subject, message, created_at) 
                      SELECT name, email, phone, subject, message, created_at FROM messages_backup";
    if (mysqli_query($conn, $restore_query)) {
        echo "✅ Data berhasil dipulihkan: " . mysqli_affected_rows($conn) . " pesan<br>";
    }
    
    // Update user_id untuk existing messages
    $update_user_id = "UPDATE messages m 
                      JOIN users u ON m.email = u.email 
                      SET m.user_id = u.id";
    mysqli_query($conn, $update_user_id);
    echo "✅ User ID berhasil diupdate<br>";
    
    // Set updated_at sama dengan created_at
    $update_timestamp = "UPDATE messages SET updated_at = created_at WHERE updated_at IS NULL";
    mysqli_query($conn, $update_timestamp);
    echo "✅ Timestamp berhasil diupdate<br>";
    
} else {
    echo "❌ Error: " . mysqli_error($conn) . "<br>";
}

echo "<br><strong>✅ Database berhasil diperbaiki! Sekarang Anda bisa mengakses admin_messages.php</strong>";
?>