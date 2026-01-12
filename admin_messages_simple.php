<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

// Handle actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'read') {
        mysqli_query($conn, "UPDATE messages SET status = 'read' WHERE id = $id");
    } elseif ($action == 'delete') {
        mysqli_query($conn, "DELETE FROM messages WHERE id = $id");
    }
    header("Location: admin_messages_simple.php");
    exit;
}

// Handle reply
if ($_POST['reply']) {
    $id = intval($_POST['id']);
    $reply = mysqli_real_escape_string($conn, $_POST['reply_text']);
    mysqli_query($conn, "UPDATE messages SET admin_reply = '$reply', status = 'replied' WHERE id = $id");
    header("Location: admin_messages_simple.php");
    exit;
}

// Get all messages
$messages = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Messages</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        .header { background: #1b1b1b; color: white; padding: 20px; border-radius: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
        .btn { padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block; margin: 2px; }
        .btn-read { background: #28a745; color: white; }
        .btn-delete { background: #dc3545; color: white; }
        .btn-reply { background: #007bff; color: white; }
        .reply-form { background: #f8f9fa; padding: 10px; margin-top: 10px; border-radius: 5px; }
        .status { padding: 5px 10px; border-radius: 15px; font-size: 12px; color: white; }
        .unread { background: #ffc107; }
        .read { background: #17a2b8; }
        .replied { background: #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📨 PESAN DARI CUSTOMER</h1>
            <p>Admin - Kelola pesan masuk</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($msg = mysqli_fetch_assoc($messages)): ?>
                <tr>
                    <td><strong><?php echo $msg['name']; ?></strong><br><small><?php echo $msg['phone']; ?></small></td>
                    <td><?php echo $msg['email']; ?></td>
                    <td><?php echo $msg['subject']; ?></td>
                    <td style="max-width: 200px;">
                        <div style="font-size: 14px; color: #666;"><?php echo substr($msg['message'], 0, 100); ?>...</div>
                        <?php if($msg['admin_reply']): ?>
                        <div style="background: #e7f3ff; padding: 10px; margin-top: 5px; border-radius: 5px;">
                            <strong>Balasan:</strong><br>
                            <?php echo $msg['admin_reply']; ?>
                        </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <span class="status <?php echo $msg['status']; ?>">
                            <?php echo strtoupper($msg['status']); ?>
                        </span>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?></td>
                    <td>
                        <?php if($msg['status'] != 'read'): ?>
                            <a href="admin_messages_simple.php?action=read&id=<?php echo $msg['id']; ?>" class="btn btn-read">✓ Baca</a>
                        <?php endif; ?>
                        
                        <?php if(!$msg['admin_reply']): ?>
                            <button onclick="showReply(<?php echo $msg['id']; ?>)" class="btn btn-reply">↩ Balas</button>
                        <?php endif; ?>
                        
                        <a href="admin_messages_simple.php?action=delete&id=<?php echo $msg['id']; ?>" class="btn btn-delete" onclick="return confirm('Hapus pesan?')">🗑 Hapus</a>
                        
                        <div id="reply-<?php echo $msg['id']; ?>" class="reply-form" style="display: none;">
                            <form method="POST">
                                <input type="hidden" name="id" value="<?php echo $msg['id']; ?>">
                                <textarea name="reply_text" placeholder="Tulis balasan..." style="width: 100%; height: 80px; padding: 10px;" required></textarea>
                                <button type="submit" name="reply" class="btn btn-reply">Kirim Balasan</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <script>
        function showReply(id) {
            document.getElementById('reply-' + id).style.display = 'block';
        }
    </script>
</body>
</html>