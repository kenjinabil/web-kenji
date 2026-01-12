<?php
// fix_messages_table.php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

// Add user_id column to messages table if it doesn't exist
$check_column = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'user_id'");
if (mysqli_num_rows($check_column) == 0) {
    $sql = "ALTER TABLE messages ADD COLUMN user_id INT NULL AFTER id";
    if (mysqli_query($conn, $sql)) {
        echo "Column user_id added successfully<br>";
    }
}

// Update existing messages with user_id based on email
$update_sql = "UPDATE messages m 
               JOIN users u ON m.email = u.email 
               SET m.user_id = u.id 
               WHERE m.user_id IS NULL";
if (mysqli_query($conn, $update_sql)) {
    echo "User IDs updated successfully: " . mysqli_affected_rows($conn) . " rows affected<br>";
}

echo "Database structure fixed successfully!";
?>