<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

// Get statistics data dengan notifikasi
$stats_query = "
    SELECT 
        (SELECT COUNT(*) FROM users) as total_users,
        (SELECT COUNT(*) FROM users WHERE role = 'admin') as total_admins,
        (SELECT COUNT(*) FROM users WHERE DATE(created_at) = CURDATE()) as today_registrations,
        (SELECT COUNT(*) FROM cars) as total_cars,
        (SELECT COUNT(*) FROM cars WHERE status = 'available') as available_cars,
        (SELECT COUNT(*) FROM test_drives) as total_test_drives,
        (SELECT COUNT(*) FROM test_drives WHERE status = 'pending') as pending_test_drives,
        (SELECT COUNT(*) FROM messages) as total_messages,
        (SELECT COUNT(*) FROM messages WHERE status = 'unread') as unread_messages
";

$stats_result = mysqli_query($conn, $stats_query);
$stats = mysqli_fetch_assoc($stats_result);

// Get recent pending test drives for notification
$pending_test_drives_query = "
    SELECT td.*, u.username, c.name as car_name 
    FROM test_drives td 
    JOIN users u ON td.user_id = u.id 
    JOIN cars c ON td.car_id = c.id 
    WHERE td.status = 'pending'
    ORDER BY td.created_at DESC 
    LIMIT 5
";
$pending_test_drives_result = mysqli_query($conn, $pending_test_drives_query);
$pending_test_drives = [];
while ($row = mysqli_fetch_assoc($pending_test_drives_result)) {
    $pending_test_drives[] = $row;
}

// Get recent unread messages
$unread_messages_query = "
    SELECT * FROM messages 
    WHERE status = 'unread'
    ORDER BY created_at DESC 
    LIMIT 5
";
$unread_messages_result = mysqli_query($conn, $unread_messages_query);
$unread_messages = [];
while ($row = mysqli_fetch_assoc($unread_messages_result)) {
    $unread_messages[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Toyota Indonesia</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <!-- Admin Header -->
    <header class="toyota-header">
        <div class="header-container">
            <a href="admin_dashboard.php" class="logo">
                <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Toyota Logo" class="logo-img">
                <span class="logo-text">TOYOTA ADMIN</span>
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="admin_dashboard.php" class="nav-link active">Dashboard</a></li>
                    <li><a href="admin_cars.php" class="nav-link">Mobil</a></li>
                    <li><a href="admin_users.php" class="nav-link">User</a></li>
                    <li><a href="admin_test_drive.php" class="nav-link">
                        Test Drive 
                        <?php if ($stats['pending_test_drives'] > 0): ?>
                            <span class="notification-badge"><?php echo $stats['pending_test_drives']; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="admin_messages.php" class="nav-link">
                        Pesan
                        <?php if ($stats['unread_messages'] > 0): ?>
                            <span class="notification-badge"><?php echo $stats['unread_messages']; ?></span>
                        <?php endif; ?>
                    </a></li>
                    <li><a href="logout.php" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="container">
            <!-- Welcome Section -->
            <div class="card mb-4">
                <div class="card-body">
                    <h1>Selamat Datang, <?php echo $_SESSION['username']; ?>! 👋</h1>
                    <p class="text-muted">Anda login sebagai Administrator - <?php echo date('l, d F Y'); ?></p>
                </div>
            </div>

            <!-- Notifications -->
            <?php if ($stats['pending_test_drives'] > 0 || $stats['unread_messages'] > 0): ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h3><i class="fas fa-bell"></i> Notifikasi</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-2">
                        <?php if ($stats['pending_test_drives'] > 0): ?>
                        <div class="alert alert-warning">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <i class="fas fa-calendar-exclamation"></i>
                                    <strong><?php echo $stats['pending_test_drives']; ?> Test Drive Pending</strong>
                                    <p style="margin: 0.25rem 0 0 0;">Perlu konfirmasi segera</p>
                                </div>
                                <a href="admin_test_drive.php" class="btn btn-warning btn-sm">Kelola</a>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($stats['unread_messages'] > 0): ?>
                        <div class="alert alert-error">
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <div>
                                    <i class="fas fa-envelope"></i>
                                    <strong><?php echo $stats['unread_messages']; ?> Pesan Belum Dibaca</strong>
                                    <p style="margin: 0.25rem 0 0 0;">Perlu ditindak lanjuti</p>
                                </div>
                                <a href="admin_messages.php" class="btn btn-danger btn-sm">Baca</a>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <div class="grid grid-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <div class="stat-icon" style="color: #3b82f6;">
                            <i class="fas fa-users fa-2x"></i>
                        </div>
                        <h3 class="stat-number"><?php echo $stats['total_users']; ?></h3>
                        <p class="stat-label">Total Users</p>
                        <small class="text-muted">+<?php echo $stats['today_registrations']; ?> hari ini</small>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div class="stat-icon" style="color: #10b981;">
                            <i class="fas fa-car fa-2x"></i>
                        </div>
                        <h3 class="stat-number"><?php echo $stats['total_cars']; ?></h3>
                        <p class="stat-label">Total Mobil</p>
                        <small class="text-muted"><?php echo $stats['available_cars']; ?> tersedia</small>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div class="stat-icon" style="color: #f59e0b;">
                            <i class="fas fa-calendar-check fa-2x"></i>
                        </div>
                        <h3 class="stat-number"><?php echo $stats['total_test_drives']; ?></h3>
                        <p class="stat-label">Test Drive</p>
                        <small class="text-muted" style="color: #ef4444;">
                            <?php echo $stats['pending_test_drives']; ?> pending
                        </small>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body text-center">
                        <div class="stat-icon" style="color: #8b5cf6;">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <h3 class="stat-number"><?php echo $stats['total_messages']; ?></h3>
                        <p class="stat-label">Pesan Masuk</p>
                        <small class="text-muted" style="color: #ef4444;">
                            <?php echo $stats['unread_messages']; ?> belum dibaca
                        </small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-4">
                        <a href="admin_cars.php" class="quick-action-card">
                            <div class="quick-action-icon" style="background: #3b82f6;">
                                <i class="fas fa-plus"></i>
                            </div>
                            <h4>Tambah Mobil</h4>
                            <p>Produk baru</p>
                        </a>
                        
                        <a href="admin_test_drive.php" class="quick-action-card">
                            <div class="quick-action-icon" style="background: #f59e0b;">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <h4>Kelola Test Drive</h4>
                            <p><?php echo $stats['pending_test_drives']; ?> pending</p>
                        </a>
                        
                        <a href="admin_messages.php" class="quick-action-card">
                            <div class="quick-action-icon" style="background: #ef4444;">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h4>Baca Pesan</h4>
                            <p><?php echo $stats['unread_messages']; ?> baru</p>
                        </a>
                        
                        <a href="admin_users.php" class="quick-action-card">
                            <div class="quick-action-icon" style="background: #10b981;">
                                <i class="fas fa-user-cog"></i>
                            </div>
                            <h4>Kelola User</h4>
                            <p>Manajemen akses</p>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="grid grid-2">
                <!-- Recent Test Drives -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-history"></i> Test Drive Terbaru</h3>
                        <a href="admin_test_drive.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($pending_test_drives)): ?>
                            <div class="text-center text-muted">
                                <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                <p>Tidak ada test drive pending</p>
                            </div>
                        <?php else: ?>
                            <div class="activity-list">
                                <?php foreach ($pending_test_drives as $booking): ?>
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: #fef3c7; color: #d97706;">
                                        <i class="fas fa-calendar"></i>
                                    </div>
                                    <div class="activity-content">
                                        <strong><?php echo $booking['username']; ?></strong>
                                        <p><?php echo $booking['car_name']; ?></p>
                                        <small class="text-muted">
                                            <?php echo date('d M H:i', strtotime($booking['preferred_date'] . ' ' . $booking['preferred_time'])); ?>
                                        </small>
                                    </div>
                                    <div class="activity-action">
                                        <a href="admin_test_drive.php" class="btn btn-warning btn-sm">Konfirmasi</a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Messages -->
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-envelope"></i> Pesan Terbaru</h3>
                        <a href="admin_messages.php" class="btn btn-primary btn-sm">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <?php if (empty($unread_messages)): ?>
                            <div class="text-center text-muted">
                                <i class="fas fa-inbox fa-2x mb-2"></i>
                                <p>Tidak ada pesan baru</p>
                            </div>
                        <?php else: ?>
                            <div class="activity-list">
                                <?php foreach ($unread_messages as $message): ?>
                                <div class="activity-item">
                                    <div class="activity-icon" style="background: #fee2e2; color: #ef4444;">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="activity-content">
                                        <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                        <p><?php echo htmlspecialchars($message['subject']); ?></p>
                                        <small class="text-muted">
                                            <?php echo date('d M H:i', strtotime($message['created_at'])); ?>
                                        </small>
                                    </div>
                                    <div class="activity-action">
                                        <a href="admin_messages.php" class="btn btn-danger btn-sm">Baca</a>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <style>
        .notification-badge {
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            margin-left: 5px;
        }
        
        .stat-icon {
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        
        .quick-action-card {
            display: block;
            text-align: center;
            padding: 1.5rem;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }
        
        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-color: #1b1b1b;
        }
        
        .quick-action-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
            font-size: 1.2rem;
        }
        
        .quick-action-card h4 {
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }
        
        .quick-action-card p {
            color: #6b7280;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .activity-list {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        
        .activity-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            background: #f8fafc;
            border-radius: 8px;
        }
        
        .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .activity-content {
            flex: 1;
        }
        
        .activity-content strong {
            display: block;
            margin-bottom: 0.25rem;
        }
        
        .activity-content p {
            margin: 0;
            font-size: 0.9rem;
            color: #6b7280;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }
    </style>
</body>
</html>