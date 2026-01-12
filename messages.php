<?php
session_start();

// Debug information
error_log("=== USER MESSAGES ACCESS ===");
error_log("User ID: " . ($_SESSION['user_id'] ?? 'NOT SET'));

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

$user_id = $_SESSION['user_id'];
$messages = [];
$error_message = '';

try {
    // First, check if user_id column exists in messages table
    $check_column = mysqli_query($conn, "SHOW COLUMNS FROM messages LIKE 'user_id'");
    $user_id_column_exists = (mysqli_num_rows($check_column) > 0);
    
    error_log("User ID column exists: " . ($user_id_column_exists ? 'YES' : 'NO'));
    
    if ($user_id_column_exists) {
        // Get user's email to also search by email
        $user_query = mysqli_query($conn, "SELECT email, username FROM users WHERE id = $user_id");
        if ($user_query && mysqli_num_rows($user_query) > 0) {
            $user_data = mysqli_fetch_assoc($user_query);
            $user_email = $user_data['email'];
            
            // Query using both user_id and email
            $messages_query = "SELECT * FROM messages 
                              WHERE user_id = $user_id OR email = '$user_email' 
                              ORDER BY created_at DESC";
        } else {
            // Fallback: only use user_id
            $messages_query = "SELECT * FROM messages 
                              WHERE user_id = $user_id 
                              ORDER BY created_at DESC";
        }
    } else {
        // If user_id column doesn't exist, get user's email and search by email only
        $user_query = mysqli_query($conn, "SELECT email, username FROM users WHERE id = $user_id");
        if ($user_query && mysqli_num_rows($user_query) > 0) {
            $user_data = mysqli_fetch_assoc($user_query);
            $user_email = $user_data['email'];
            
            $messages_query = "SELECT * FROM messages 
                              WHERE email = '$user_email' 
                              ORDER BY created_at DESC";
        } else {
            $messages_query = "SELECT * FROM messages WHERE 1=0"; // Return empty result
        }
    }
    
    error_log("Final query: " . $messages_query);
    
    $messages_result = mysqli_query($conn, $messages_query);
    
    if ($messages_result) {
        while ($row = mysqli_fetch_assoc($messages_result)) {
            $messages[] = $row;
        }
        error_log("Fetched " . count($messages) . " messages");
    } else {
        $error_message = "Error fetching messages: " . mysqli_error($conn);
        error_log("Query error: " . mysqli_error($conn));
    }
    
} catch (Exception $e) {
    $error_message = "System error: " . $e->getMessage();
    error_log("Exception: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Saya - Toyota</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            color: #333;
        }
        
        .user-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            color: white;
            padding: 1rem 2rem;
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: white;
        }
        
        .logo-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        .logo-text {
            font-size: 1.5rem;
            font-weight: bold;
            color: #ffcc00;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
            align-items: center;
        }
        
        .nav-link {
            color: white;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: #ffcc00;
        }
        
        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #dc2626;
            color: white;
        }
        
        .btn-primary:hover {
            background: #b91c1c;
        }
        
        .main-content {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .card-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            color: white;
            padding: 1.5rem 2rem;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .message-card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid #3b82f6;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .admin-reply {
            background: #f0f9ff;
            border-left: 4px solid #10b981;
            padding: 1rem;
            border-radius: 8px;
            margin-top: 1rem;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-unread { background: #fee2e2; color: #dc2626; }
        .status-read { background: #dbeafe; color: #1d4ed8; }
        .status-replied { background: #dcfce7; color: #166534; }
        
        .text-center {
            text-align: center;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .alert-info {
            background: #dbeafe;
            color: #1d4ed8;
            border: 1px solid #93c5fd;
        }
        
        .debug-info {
            background: #f3f4f6;
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
            font-family: monospace;
            font-size: 12px;
        }
        
        @media (max-width: 768px) {
            .nav-menu {
                flex-direction: column;
                gap: 1rem;
            }
            
            .header-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .message-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- User Header -->
    <header class="user-header">
        <div class="header-container">
            <a href="dashboard.php" class="logo">
                <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Toyota Logo" class="logo-img">
                <span class="logo-text">TOYOTA</span>
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="dashboard.php" class="nav-link">Beranda</a></li>
                    <li><a href="cars.php" class="nav-link">Mobil</a></li>
                    <li><a href="test_drive.php" class="nav-link">Test Drive</a></li>
                    <li><a href="messages.php" class="nav-link active">Pesan Saya</a></li>
                    <li><a href="logout.php" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-envelope"></i> Pesan Saya</h1>
                <p>Riwayat pesan yang telah Anda kirim ke Toyota</p>
            </div>
            
            <div class="card-body">
                <!-- Debug Information (bisa dihapus setelah berhasil) -->
                <div class="debug-info">
                    <strong>Debug Info:</strong><br>
                    User ID: <?php echo $user_id; ?><br>
                    Messages Found: <?php echo count($messages); ?><br>
                    <?php if (isset($user_data)): ?>
                    User Email: <?php echo $user_data['email']; ?>
                    <?php endif; ?>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <?php if (empty($messages)): ?>
                    <div class="text-center" style="padding: 3rem;">
                        <i class="fas fa-envelope-open fa-3x mb-3" style="color: #6b7280;"></i>
                        <h3 style="color: #6b7280; margin-bottom: 1rem;">Belum ada pesan</h3>
                        <p style="color: #9ca3af;">Kirim pesan pertama Anda melalui halaman kontak</p>
                        <a href="dashboard.php#kontak" class="btn btn-primary mt-3">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Ditemukan <?php echo count($messages); ?> pesan
                    </div>
                    
                    <div class="messages-list">
                        <?php foreach ($messages as $message): ?>
                        <div class="message-card">
                            <div class="message-header">
                                <div>
                                    <h3 style="margin: 0 0 0.25rem 0; color: #1f2937;"><?php echo htmlspecialchars($message['subject']); ?></h3>
                                    <p style="margin: 0; color: #6b7280; font-size: 0.9rem;">
                                        <?php echo date('d F Y H:i', strtotime($message['created_at'])); ?>
                                    </p>
                                </div>
                                <span class="status-badge status-<?php echo $message['status']; ?>">
                                    <?php 
                                    $statusText = [
                                        'unread' => 'BELUM DIBACA',
                                        'read' => 'SUDAH DIBACA', 
                                        'replied' => 'SUDAH DIBALAS'
                                    ];
                                    echo $statusText[$message['status']] ?? $message['status'];
                                    ?>
                                </span>
                            </div>
                            
                            <div class="message-content">
                                <p style="margin: 0 0 1rem 0; color: #374151; line-height: 1.6;">
                                    <?php echo nl2br(htmlspecialchars($message['message'])); ?>
                                </p>
                                
                                <?php if (!empty($message['admin_reply'])): ?>
                                <div class="admin-reply">
                                    <h4 style="margin: 0 0 0.5rem 0; color: #065f46;">
                                        <i class="fas fa-reply"></i> Balasan dari Toyota:
                                    </h4>
                                    <p style="margin: 0; color: #374151; line-height: 1.6;">
                                        <?php echo nl2br(htmlspecialchars($message['admin_reply'])); ?>
                                    </p>
                                    <small style="color: #6b7280; margin-top: 0.5rem; display: block;">
                                        Dibalas pada: <?php echo date('d F Y H:i', strtotime($message['updated_at'] ?? $message['created_at'])); ?>
                                    </small>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script>
        console.log('User Messages Page Loaded');
        console.log('Total messages: <?php echo count($messages); ?>');
    </script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>