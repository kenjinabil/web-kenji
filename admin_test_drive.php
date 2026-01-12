<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

// SIMPLE HANDLING - PASTI WORK
if (isset($_GET['action']) && isset($_GET['id'])) {
    $booking_id = intval($_GET['id']);
    $action = $_GET['action'];
    
    if ($action == 'confirm') {
        $sql = "UPDATE test_drives SET status = 'confirmed' WHERE id = $booking_id";
        if (mysqli_query($conn, $sql)) {
            $success = "Booking berhasil dikonfirmasi!";
        }
    }
    elseif ($action == 'complete') {
        $sql = "UPDATE test_drives SET status = 'completed' WHERE id = $booking_id";
        if (mysqli_query($conn, $sql)) {
            $success = "Test drive selesai!";
        }
    }
    elseif ($action == 'cancel') {
        $sql = "UPDATE test_drives SET status = 'cancelled' WHERE id = $booking_id";
        if (mysqli_query($conn, $sql)) {
            $success = "Booking dibatalkan!";
        }
    }
    
    // Redirect untuk refresh data
    header("Location: admin_test_drive.php?success=" . urlencode($success));
    exit;
}

// Get success message from URL
if (isset($_GET['success'])) {
    $success = $_GET['success'];
}

// Get bookings
$bookings_query = "SELECT td.*, u.username, c.name as car_name 
                   FROM test_drives td 
                   JOIN users u ON td.user_id = u.id 
                   JOIN cars c ON td.car_id = c.id 
                   ORDER BY td.created_at DESC";
$bookings_result = mysqli_query($conn, $bookings_query);
$bookings = [];
if ($bookings_result) {
    while ($row = mysqli_fetch_assoc($bookings_result)) {
        $bookings[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Test Drive</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: Arial, sans-serif; 
            margin: 20px; 
            background: #f5f5f5;
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white; 
            padding: 20px; 
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 15px;
        }
        .success { 
            background: #d4edda; 
            color: #155724; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px;
        }
        th, td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd;
        }
        th { 
            background: #2c3e50; 
            color: white; 
        }
        tr:hover { 
            background: #f8f9fa; 
        }
        .btn { 
            padding: 8px 15px; 
            border: none; 
            border-radius: 5px; 
            cursor: pointer; 
            color: white;
            text-decoration: none;
            display: inline-block;
            margin: 2px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .btn-back { 
            background: #6c757d; 
            padding: 10px 20px;
        }
        .btn-back:hover {
            background: #5a6268;
        }
        .btn-confirm { background: #28a745; }
        .btn-complete { background: #17a2b8; }
        .btn-cancel { background: #dc3545; }
        .btn:hover { 
            opacity: 0.9; 
            transform: translateY(-2px);
        }
        .status { 
            padding: 6px 12px; 
            border-radius: 15px; 
            font-size: 12px; 
            font-weight: bold;
            color: white;
        }
        .pending { background: #ffc107; }
        .confirmed { background: #28a745; }
        .completed { background: #17a2b8; }
        .cancelled { background: #dc3545; }
        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER DENGAN BUTTON KEMBALI -->
        <div class="header">
            <div>
                <h1><i class="fas fa-calendar-check"></i> Kelola Test Drive</h1>
                <p style="color: #6c757d; margin: 5px 0 0 0;">Konfirmasi booking test drive dari customer</p>
            </div>
            <div>
                <a href="admin_dashboard.php" class="btn btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Mobil</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            <i class="fas fa-calendar-times" style="font-size: 48px; color: #dee2e6; margin-bottom: 15px;"></i>
                            <h3 style="color: #6c757d;">Belum ada booking test drive</h3>
                            <p style="color: #adb5bd;">Customer akan muncul di sini setelah melakukan booking</p>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($booking['username']); ?></strong>
                            <?php if ($booking['notes']): ?>
                                <br><small style="color: #6c757d;"><?php echo substr($booking['notes'], 0, 50); ?>...</small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $booking['car_name']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($booking['preferred_date'])); ?></td>
                        <td><?php echo $booking['preferred_time']; ?></td>
                        <td>
                            <span class="status <?php echo $booking['status']; ?>">
                                <?php 
                                $statusText = [
                                    'pending' => 'MENUNGGU',
                                    'confirmed' => 'DIKONFIRMASI', 
                                    'completed' => 'SELESAI',
                                    'cancelled' => 'DIBATALKAN'
                                ];
                                echo $statusText[$booking['status']];
                                ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <!-- BUTTON KONFIRMASI - PAKAI GET METHOD, PASTI WORK -->
                                <?php if ($booking['status'] == 'pending'): ?>
                                    <a href="admin_test_drive.php?action=confirm&id=<?php echo $booking['id']; ?>" 
                                       class="btn btn-confirm"
                                       onclick="return confirm('Konfirmasi booking test drive ini?')">
                                        <i class="fas fa-check"></i> Konfirmasi
                                    </a>
                                    
                                    <a href="admin_test_drive.php?action=cancel&id=<?php echo $booking['id']; ?>" 
                                       class="btn btn-cancel"
                                       onclick="return confirm('Batalkan booking test drive ini?')">
                                        <i class="fas fa-times"></i> Tolak
                                    </a>
                                <?php elseif ($booking['status'] == 'confirmed'): ?>
                                    <a href="admin_test_drive.php?action=complete&id=<?php echo $booking['id']; ?>" 
                                       class="btn btn-complete"
                                       onclick="return confirm('Tandai test drive sebagai selesai?')">
                                        <i class="fas fa-flag-checkered"></i> Selesai
                                    </a>
                                <?php else: ?>
                                    <span style="color: #6c757d; font-size: 12px;">Tidak ada aksi</span>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- BUTTON KEMBALI DI BAWAH JUGA -->
        <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #e9ecef;">
            <a href="admin_dashboard.php" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard Admin
            </a>
        </div>
    </div>

    <script>
        // SEDERHANA TAPI PASTI WORK
        console.log('Admin Test Drive Loaded');
        
        // Tambahkan loading state pada klik link
        document.querySelectorAll('a.btn').forEach(link => {
            link.addEventListener('click', function(e) {
                // Skip untuk button kembali
                if (this.classList.contains('btn-back')) return;
                
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                this.style.pointerEvents = 'none';
                this.style.opacity = '0.7';
                
                // Reset setelah 3 detik (fallback)
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.style.pointerEvents = 'auto';
                    this.style.opacity = '1';
                }, 3000);
            });
        });

        // Auto hide success message setelah 5 detik
        setTimeout(() => {
            const successMsg = document.querySelector('.success');
            if (successMsg) {
                successMsg.style.display = 'none';
            }
        }, 5000);
    </script>
</body>
</html>