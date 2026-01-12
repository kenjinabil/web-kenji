<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Get user's email
$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT email FROM users WHERE id = $user_id"));
$user_email = $user['email'];

// Get messages by email
$messages = mysqli_query($conn, "SELECT * FROM messages WHERE email = '$user_email' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesan Saya</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .header { background: #1b1b1b; color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        .message { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 8px; border-left: 4px solid #007bff; }
        .reply { background: #e7f3ff; padding: 10px; margin-top: 10px; border-radius: 5px; border-left: 3px solid #28a745; }
        .status { padding: 5px 10px; border-radius: 15px; font-size: 12px; color: white; display: inline-block; }
        .unread { background: #ffc107; }
        .read { background: #17a2b8; }
        .replied { background: #28a745; }
        .btn { background: #dc3545; color: white; padding: 10px 20px; border: none; border-radius: 5px; text-decoration: none; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📨 PESAN SAYA</h1>
            <p>Riwayat pesan yang Anda kirim</p>
        </div>

        <?php if(mysqli_num_rows($messages) > 0): ?>
            <?php while($msg = mysqli_fetch_assoc($messages)): ?>
            <div class="message">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <h3 style="margin: 0;"><?php echo $msg['subject']; ?></h3>
                    <span class="status <?php echo $msg['status']; ?>">
                        <?php echo strtoupper($msg['status']); ?>
                    </span>
                </div>
                <p><strong>Tanggal:</strong> <?php echo date('d F Y H:i', strtotime($msg['created_at'])); ?></p>
                <p><strong>Pesan:</strong><br><?php echo nl2br($msg['message']); ?></p>
                
                <?php if($msg['admin_reply']): ?>
                <div class="reply">
                    <strong>🔵 Balasan dari Toyota:</strong><br>
                    <?php echo nl2br($msg['admin_reply']); ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 20px;">📭</div>
                <h3 style="color: #666;">Belum ada pesan</h3>
                <p>Kirim pesan pertama Anda melalui halaman kontak</p>
                <a href="dashboard.php#kontak" class="btn">Kirim Pesan</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>