<?php
include 'config.php';

echo "<h3>Memperbaiki Tabel Messages...</h3>";

// Check current table structure
$result = mysqli_query($conn, "SHOW COLUMNS FROM messages");
echo "<h4>Struktur Tabel Saat Ini:</h4>";
while ($col = mysqli_fetch_assoc($result)) {
    echo "{$col['Field']} - {$col['Type']}<br>";
}

// Add user_id column if it doesn't exist
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'user_id'");
if (mysqli_num_rows($check_column) == 0) {
    echo "<br>🔄 Menambahkan kolom user_id...<br>";
    $sql = "ALTER TABLE messages ADD COLUMN user_id INT NULL AFTER id";
    if (mysqli_query($conn, $sql)) {
        echo "✅ Kolom user_id berhasil ditambahkan<br>";
    } else {
        echo "❌ Error: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "<br>✅ Kolom user_id sudah ada<br>";
}

// Add foreign key constraint
echo "<br>🔄 Menambahkan foreign key constraint...<br>";
$sql = "ALTER TABLE messages ADD CONSTRAINT fk_messages_user_id 
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL";
if (mysqli_query($conn, $sql)) {
    echo "✅ Foreign key constraint berhasil ditambahkan<br>";
} else {
    echo "⚠️ Foreign key mungkin sudah ada: " . mysqli_error($conn) . "<br>";
}

echo "<h3>🎉 Perbaikan selesai!</h3>";
?>