<?php
session_start();

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['send_reply'])) {
        $message_id = intval($_POST['message_id']);
        $admin_reply = mysqli_real_escape_string($conn, $_POST['admin_reply']);
        
        $sql = "UPDATE messages SET admin_reply = '$admin_reply', status = 'replied', updated_at = NOW() WHERE id = $message_id";
        if (mysqli_query($conn, $sql)) {
            $success = "✅ Balasan berhasil dikirim!";
        } else {
            $error = "❌ Error: " . mysqli_error($conn);
        }
    }
}

// Handle GET actions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $message_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    switch($action) {
        case 'read':
            $sql = "UPDATE messages SET status = 'read', updated_at = NOW() WHERE id = $message_id";
            break;
        case 'unread':
            $sql = "UPDATE messages SET status = 'unread', updated_at = NOW() WHERE id = $message_id";
            break;
        case 'delete':
            $sql = "DELETE FROM messages WHERE id = $message_id";
            break;
        case 'view':
            break;
    }
    
    if (isset($sql) && mysqli_query($conn, $sql)) {
        $success = "✅ Aksi berhasil dilakukan!";
    }
    
    if ($action != 'view') {
        header("Location: admin_messages.php");
        exit;
    }
}

// Get all messages
$messages_query = "SELECT m.*, u.username 
                   FROM messages m 
                   LEFT JOIN users u ON m.user_id = u.id 
                   ORDER BY 
                     CASE m.status 
                         WHEN 'unread' THEN 1
                         WHEN 'read' THEN 2
                         WHEN 'replied' THEN 3
                     END, 
                     m.created_at DESC";
$messages_result = mysqli_query($conn, $messages_query);

$messages = [];
if ($messages_result) {
    while ($row = mysqli_fetch_assoc($messages_result)) {
        $messages[] = $row;
    }
}

// Get message details for view
$view_message = null;
if (isset($_GET['action']) && $_GET['action'] == 'view' && isset($_GET['id'])) {
    $message_id = intval($_GET['id']);
    $view_query = "SELECT * FROM messages WHERE id = $message_id";
    $view_result = mysqli_query($conn, $view_query);
    if ($view_result && mysqli_num_rows($view_result) > 0) {
        $view_message = mysqli_fetch_assoc($view_result);
    }
}

// Hitung statistik dengan benar
$total_messages = count($messages);
$unread_count = 0;
$read_count = 0;
$replied_count = 0;

foreach ($messages as $message) {
    if (!empty($message['admin_reply'])) {
        $replied_count++;
    } else {
        switch ($message['status']) {
            case 'unread': $unread_count++; break;
            case 'read': $read_count++; break;
            case 'replied': $replied_count++; break;
            default: $read_count++; break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Customer - Admin Toyota</title>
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
        
        .admin-header {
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
        
        .alert {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }
        
        .stat-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            border-radius: 10px;
            color: white;
            min-width: 100px;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .stat-label {
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }
        
        th {
            background: #f8fafc;
            font-weight: 600;
            color: #374151;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .text-center {
            text-align: center;
        }
        
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .btn-sm {
            padding: 6px 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12px;
            transition: all 0.3s;
        }
        
        .btn-read { background: #10b981; color: white; }
        .btn-unread { background: #f59e0b; color: white; }
        .btn-reply { background: #3b82f6; color: white; }
        .btn-delete { background: #ef4444; color: white; }
        .btn-view { background: #8b5cf6; color: white; }
        
        .reply-form {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 10px;
            border-left: 4px solid #3498db;
        }
        
        .reply-textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            resize: vertical;
            min-height: 80px;
            margin-bottom: 10px;
            font-family: inherit;
        }
        
        .admin-reply-display {
            background: #e8f4fd;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            border-left: 3px solid #3498db;
            font-size: 14px;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .status-unread { background: #fee2e2; color: #dc2626; }
        .status-read { background: #dbeafe; color: #1d4ed8; }
        .status-replied { background: #dcfce7; color: #166534; }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        
        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 0;
            border-radius: 10px;
            width: 90%;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
        }
        
        .modal-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            color: white;
            padding: 1.5rem 2rem;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 2rem;
        }
        
        .close {
            color: white;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        
        .message-detail {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }
        
        .message-content {
            background: white;
            padding: 1rem;
            border-radius: 5px;
            border-left: 4px solid #3b82f6;
            margin: 1rem 0;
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
            
            .action-bar {
                flex-direction: column;
                align-items: stretch;
            }
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <div class="header-container">
            <a href="admin_dashboard.php" class="logo">
                <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Toyota Logo" class="logo-img">
                <span class="logo-text">TOYOTA ADMIN</span>
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="admin_dashboard.php" class="nav-link">Dashboard</a></li>
                    <li><a href="admin_cars.php" class="nav-link">Mobil</a></li>
                    <li><a href="admin_users.php" class="nav-link">User</a></li>
                    <li><a href="admin_test_drive.php" class="nav-link">Test Drive</a></li>
                    <li><a href="admin_messages.php" class="nav-link active">Pesan</a></li>
                    <li><a href="logout.php" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt"></i>Logout
                    </a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-content">
        <div class="card">
            <div class="card-header">
                <h1><i class="fas fa-envelope"></i> Pesan dari Customer</h1>
                <p>Kelola semua pesan yang masuk dari pengguna</p>
            </div>
            
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error"><?php echo $error; ?></div>
                <?php endif; ?>

                <div class="action-bar">
                    <div>
                        <button class="btn btn-primary">
                            <i class="fas fa-envelope"></i> Total Pesan: <?php echo $total_messages; ?>
                        </button>
                    </div>
                    
                    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                        <div class="stat-badge" style="background: #ef4444;">
                            <span class="stat-number"><?php echo $unread_count; ?></span>
                            <span class="stat-label">Belum Dibaca</span>
                        </div>
                        <div class="stat-badge" style="background: #3b82f6;">
                            <span class="stat-number"><?php echo $read_count; ?></span>
                            <span class="stat-label">Sudah Dibaca</span>
                        </div>
                        <div class="stat-badge" style="background: #10b981;">
                            <span class="stat-number"><?php echo $replied_count; ?></span>
                            <span class="stat-label">Sudah Dibalas</span>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Pengirim</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Subjek</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($messages)): ?>
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada pesan yang masuk</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($messages as $message): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($message['name']); ?></strong>
                                        <?php if (!empty($message['username'])): ?>
                                            <br><small>@<?php echo $message['username']; ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($message['email']); ?></td>
                                    <td><?php echo htmlspecialchars($message['phone'] ?? '-'); ?></td>
                                    <td><?php echo htmlspecialchars($message['subject']); ?></td>
                                    <td>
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
                                    </td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($message['created_at'])); ?></td>
                                    <td>
                                        <div class="action-buttons">
                                            <button onclick="viewMessage(<?php echo $message['id']; ?>)" 
                                                    class="btn-sm btn-view" title="Lihat Detail Pesan">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            
                                            <?php if ($message['status'] != 'read'): ?>
                                                <a href="admin_messages.php?action=read&id=<?php echo $message['id']; ?>" 
                                                   class="btn-sm btn-read" title="Tandai sudah dibaca">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if ($message['status'] != 'unread'): ?>
                                                <a href="admin_messages.php?action=unread&id=<?php echo $message['id']; ?>" 
                                                   class="btn-sm btn-unread" title="Tandai belum dibaca">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                            
                                            <?php if (empty($message['admin_reply'])): ?>
                                                <button type="button" onclick="toggleReplyForm(<?php echo $message['id']; ?>)" 
                                                        class="btn-sm btn-reply" title="Balas Pesan">
                                                    <i class="fas fa-reply"></i>
                                                </button>
                                                
                                                <div id="replyForm-<?php echo $message['id']; ?>" class="reply-form" style="display: none;">
                                                    <form method="POST">
                                                        <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                        <textarea name="admin_reply" class="reply-textarea" 
                                                                  placeholder="Tulis balasan untuk user..." required></textarea>
                                                        <div style="display: flex; gap: 0.5rem;">
                                                            <button type="submit" name="send_reply" class="btn-sm btn-reply">
                                                                <i class="fas fa-paper-plane"></i> Kirim Balasan
                                                            </button>
                                                            <button type="button" onclick="toggleReplyForm(<?php echo $message['id']; ?>)" 
                                                                    class="btn-sm" style="background: #6b7280; color: white;">
                                                                Batal
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            <?php else: ?>
                                                <div class="admin-reply-display">
                                                    <strong>Balasan Anda:</strong><br>
                                                    <?php echo nl2br(htmlspecialchars($message['admin_reply'])); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <a href="admin_messages.php?action=delete&id=<?php echo $message['id']; ?>" 
                                               class="btn-sm btn-delete"
                                               onclick="return confirm('Hapus pesan ini?')"
                                               title="Hapus Pesan">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Message Detail Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detail Pesan</h2>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div class="modal-body">
                <?php if ($view_message): ?>
                <div class="message-detail">
                    <h3>Informasi Pengirim</h3>
                    <p><strong>Nama:</strong> <?php echo htmlspecialchars($view_message['name']); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($view_message['email']); ?></p>
                    <p><strong>Telepon:</strong> <?php echo htmlspecialchars($view_message['phone'] ?? '-'); ?></p>
                    <p><strong>Subjek:</strong> <?php echo htmlspecialchars($view_message['subject']); ?></p>
                    <p><strong>Tanggal:</strong> <?php echo date('d F Y H:i', strtotime($view_message['created_at'])); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo $view_message['status']; ?>">
                            <?php echo $view_message['status'] == 'replied' ? 'SUDAH DIBALAS' : 'DIBACA'; ?>
                        </span>
                    </p>
                </div>
                
                <div class="message-content">
                    <h3>Isi Pesan:</h3>
                    <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($view_message['message']); ?></p>
                </div>
                
                <?php if (!empty($view_message['admin_reply'])): ?>
                <div class="admin-reply-display">
                    <h3>Balasan Admin:</h3>
                    <p style="white-space: pre-wrap;"><?php echo htmlspecialchars($view_message['admin_reply']); ?></p>
                    <small>Dibalas pada: <?php echo date('d F Y H:i', strtotime($view_message['updated_at'])); ?></small>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        function toggleReplyForm(messageId) {
            const form = document.getElementById('replyForm-' + messageId);
            form.style.display = form.style.display === 'none' ? 'block' : 'none';
        }

        function viewMessage(messageId) {
            window.location.href = 'admin_messages.php?action=view&id=' + messageId;
        }

        function closeModal() {
            document.getElementById('messageModal').style.display = 'none';
            window.history.replaceState({}, document.title, window.location.pathname);
        }

        <?php if ($view_message): ?>
        document.getElementById('messageModal').style.display = 'block';
        <?php endif; ?>

        window.onclick = function(event) {
            const modal = document.getElementById('messageModal');
            if (event.target == modal) {
                closeModal();
            }
        }

        setTimeout(() => {
            const successMsg = document.querySelector('.alert-success');
            if (successMsg) successMsg.style.display = 'none';
        }, 5000);
    </script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</body>
</html>