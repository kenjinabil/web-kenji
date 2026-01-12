<?php
include 'config.php';

echo "<h2>Memperbarui Struktur Database...</h2>";

// Tambah kolom last_login ke users
$sql1 = "ALTER TABLE users ADD COLUMN IF NOT EXISTS last_login TIMESTAMP NULL AFTER created_at";
if (mysqli_query($conn, $sql1)) {
    echo "✓ Kolom last_login berhasil ditambahkan<br>";
} else {
    echo "✗ Error menambahkan last_login: " . mysqli_error($conn) . "<br>";
}

// Buat tabel cars
$sql2 = "CREATE TABLE IF NOT EXISTS cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    type VARCHAR(50) NOT NULL,
    price DECIMAL(15,2) NOT NULL,
    description TEXT,
    specs JSON,
    features JSON,
    image_path VARCHAR(500),
    status ENUM('available', 'sold', 'maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql2)) {
    echo "✓ Tabel cars berhasil dibuat/diperbarui<br>";
} else {
    echo "✗ Error membuat tabel cars: " . mysqli_error($conn) . "<br>";
}

// Buat tabel test_drives
$sql3 = "CREATE TABLE IF NOT EXISTS test_drives (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    notes TEXT,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
)";
if (mysqli_query($conn, $sql3)) {
    echo "✓ Tabel test_drives berhasil dibuat/diperbarui<br>";
} else {
    echo "✗ Error membuat tabel test_drives: " . mysqli_error($conn) . "<br>";
}

// Buat tabel messages
$sql4 = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (mysqli_query($conn, $sql4)) {
    echo "✓ Tabel messages berhasil dibuat/diperbarui<br>";
} else {
    echo "✗ Error membuat tabel messages: " . mysqli_error($conn) . "<br>";
}

echo "<h3 style='color: green;'>Update database selesai!</h3>";
echo "<a href='admin_cars.php'>Kembali ke Manajemen Mobil</a>";
?>