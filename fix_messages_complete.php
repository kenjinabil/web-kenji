<?php
include 'config.php';

echo "<h3>Memperbaiki Tabel Messages Secara Lengkap...</h3>";

// 1. Check if table exists
$result = mysqli_query($conn, "SHOW TABLES LIKE 'messages'");
if (mysqli_num_rows($result) == 0) {
    echo "❌ Table 'messages' doesn't exist. Creating...<br>";
    
    $create_table = "CREATE TABLE messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NULL,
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
    
    if (mysqli_query($conn, $create_table)) {
        echo "✅ Table 'messages' created successfully!<br>";
    } else {
        echo "❌ Error creating table: " . mysqli_error($conn) . "<br>";
        exit;
    }
} else {
    echo "✅ Table 'messages' exists.<br>";
}

// 2. Check and add user_id column
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'user_id'");
if (mysqli_num_rows($check_column) == 0) {
    echo "🔄 Adding user_id column...<br>";
    $sql = "ALTER TABLE messages ADD COLUMN user_id INT NULL AFTER id";
    if (mysqli_query($conn, $sql)) {
        echo "✅ Column user_id added successfully<br>";
    } else {
        echo "❌ Error adding column: " . mysqli_error($conn) . "<br>";
    }
} else {
    echo "✅ Column user_id already exists<br>";
}

// 3. Show current structure
echo "<h4>Current Table Structure:</h4>";
$columns = mysqli_query($conn, "SHOW COLUMNS FROM messages");
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
while ($col = mysqli_fetch_assoc($columns)) {
    echo "<tr>";
    echo "<td>{$col['Field']}</td>";
    echo "<td>{$col['Type']}</td>";
    echo "<td>{$col['Null']}</td>";
    echo "<td>{$col['Key']}</td>";
    echo "<td>{$col['Default']}</td>";
    echo "<td>{$col['Extra']}</td>";
    echo "</tr>";
}
echo "</table>";

// 4. Insert sample data
$count_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM messages");
$count_row = mysqli_fetch_assoc($count_result);
if ($count_row['total'] == 0) {
    echo "<br>📝 Inserting sample messages...<br>";
    
    $sample_messages = [
        "INSERT INTO messages (name, email, phone, subject, message, status) VALUES 
        ('John Doe', 'john@example.com', '08123456789', 'Informasi Produk', 'Saya ingin informasi tentang Toyota Veloz', 'unread')",
        
        "INSERT INTO messages (name, email, phone, subject, message, status, admin_reply) VALUES 
        ('Jane Smith', 'jane@example.com', '08198765432', 'Test Drive', 'Saya ingin jadwal test drive Fortuner', 'replied', 'Terima kasih atas minat Anda. Silakan datang ke showroom kami untuk test drive.')",
        
        "INSERT INTO messages (user_id, name, email, phone, subject, message, status) VALUES 
        (1, 'Admin User', 'admin@toyota.com', '08111222333', 'Pertanyaan', 'Ini pesan dari user yang login', 'read')"
    ];
    
    foreach ($sample_messages as $sql) {
        if (mysqli_query($conn, $sql)) {
            echo "✅ Sample message inserted<br>";
        } else {
            echo "❌ Error inserting: " . mysqli_error($conn) . "<br>";
        }
    }
} else {
    echo "<br>📊 Total messages in database: " . $count_row['total'] . "<br>";
}

echo "<h3>🎉 Database repair completed!</h3>";
echo "<p><a href='messages.php'>Test Messages Page</a></p>";
echo "<p><a href='admin_messages.php'>Test Admin Messages Page</a></p>";
?>