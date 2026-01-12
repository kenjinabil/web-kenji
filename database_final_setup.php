<?php
include 'config.php';

// Create tables if not exists
$tables = [
    "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        role ENUM('user', 'admin') DEFAULT 'user',
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS cars (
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
    )",
    
    "CREATE TABLE IF NOT EXISTS test_drives (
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
    )",
    
    "CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20),
        subject VARCHAR(255),
        message TEXT NOT NULL,
        status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "✅ Table created successfully<br>";
    } else {
        echo "❌ Error: " . mysqli_error($conn) . "<br>";
    }
}

// Insert default admin user
$admin_password = password_hash('admin123', PASSWORD_DEFAULT);
$admin_sql = "INSERT IGNORE INTO users (username, email, password, role) 
              VALUES ('admin', 'admin@toyota.com', '$admin_password', 'admin')";

if (mysqli_query($conn, $admin_sql)) {
    echo "✅ Admin user created (username: admin, password: admin123)<br>";
}

// Insert sample cars
$sample_cars = [
    "INSERT IGNORE INTO cars (name, type, price, description, image_path) VALUES 
    ('Toyota Veloz', 'MPV', 297200000, 'MPV keluarga dengan desain modern dan fitur lengkap', 'https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/IrKBl63ofnnMjkrJAUn7P9JC9XyuLO4xyJrYGodV.png')",
    
    "INSERT IGNORE INTO cars (name, type, price, description, image_path) VALUES 
    ('Toyota Fortuner', 'SUV', 495000000, 'SUV tangguh dengan performa handal di segala medan', 'https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/TsmG5vlpC4cZdFgRtGW06zHSNhczQdAgddjwXv0d.png')",
    
    "INSERT IGNORE INTO cars (name, type, price, description, image_path) VALUES 
    ('Toyota Corolla Cross', 'SUV', 445000000, 'SUV compact dengan teknologi hybrid terdepan', 'https://d1g6w7sntckt92.cloudfront.net/public/images/car_variant_image/FBZdBwTJsLAezBCTXQSeYOSZjweGFHOu6Sc47L4k.png')"
];

foreach ($sample_cars as $sql) {
    if (mysqli_query($conn, $sql)) {
        echo "✅ Sample car inserted<br>";
    }
}

echo "<h3>🎉 Database setup completed!</h3>";
echo "<p><strong>Admin Login:</strong> username: admin, password: admin123</p>";
echo "<a href='index.php' class='btn'>Go to Website</a>";

mysqli_close($conn);
?>