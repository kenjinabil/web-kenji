<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Enhanced statistics
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM users WHERE role = 'admin') as total_admins,
        (SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()) as today_registrations,
        (SELECT COUNT(*) FROM cars) as total_cars,
        (SELECT COUNT(*) FROM cars WHERE status = 'available') as available_cars,
        (SELECT COUNT(*) FROM test_drives) as total_test_drives,
        (SELECT COUNT(*) FROM test_drives WHERE status = 'pending') as pending_test_drives,
        (SELECT COUNT(*) FROM service_bookings) as total_service_bookings,
        (SELECT COUNT(*) FROM service_bookings WHERE status = 'pending') as pending_service_bookings,
        (SELECT COUNT(*) FROM reviews) as total_reviews,
        (SELECT COUNT(*) FROM messages WHERE status = 'unread') as unread_messages
";

$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Recent activities
$recent_activities = [];

// Recent test drives
$recent_test_drives_query = "
    SELECT td.*, u.username, c.name as car_name 
    FROM test_drives td 
    JOIN users u ON td.user_id = u.id 
    JOIN cars c ON td.car_id = c.id 
    ORDER BY td.created_at DESC LIMIT 5
";
$recent_test_drives_result = mysqli_query($conn, $recent_test_drives_query);
while ($row = mysqli_fetch_assoc($recent_test_drives_result)) {
    $recent_activities[] = [
        'type' => 'test_drive',
        'data' => $row,
        'timestamp' => $row['created_at']
    ];
}

// Recent service bookings
$recent_service_query = "
    SELECT sb.*, u.username 
    FROM service_bookings sb 
    JOIN users u ON sb.user_id = u.id 
    ORDER BY sb.created_at DESC LIMIT 5
";
$recent_service_result = mysqli_query($conn, $recent_service_query);
while ($row = mysqli_fetch_assoc($recent_service_result)) {
    $recent_activities[] = [
        'type' => 'service',
        'data' => $row,
        'timestamp' => $row['created_at']
    ];
}

// Sort activities by timestamp
usort($recent_activities, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});

// Get only latest 5 activities
$recent_activities = array_slice($recent_activities, 0, 5);
?>