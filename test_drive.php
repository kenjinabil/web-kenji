<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$success = '';
$error = '';

// Get available cars
$cars_query = "SELECT * FROM cars WHERE status = 'available' ORDER BY name";
$cars_result = mysqli_query($conn, $cars_query);
$cars = [];
if ($cars_result) {
    while ($row = mysqli_fetch_assoc($cars_result)) {
        $cars[] = $row;
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_test_drive'])) {
    $user_id = $_SESSION['user_id'];
    $car_id = intval($_POST['car_id']);
    $preferred_date = mysqli_real_escape_string($conn, $_POST['preferred_date']);
    $preferred_time = mysqli_real_escape_string($conn, $_POST['preferred_time']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);

    // Validate date (must be at least tomorrow)
    $selected_date = strtotime($preferred_date);
    $tomorrow = strtotime('+1 day');

    if ($selected_date < $tomorrow) {
        $error = "Pilih tanggal minimal besok!";
    } else {
        // Check if user already has pending test drive for this car
        $check_sql = "SELECT id FROM test_drives WHERE user_id = '$user_id' AND car_id = '$car_id' AND status = 'pending'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $error = "Anda sudah memiliki booking test drive untuk mobil ini yang masih pending!";
        } else {
            $sql = "INSERT INTO test_drives (user_id, car_id, preferred_date, preferred_time, notes, status, created_at) 
                    VALUES ('$user_id', '$car_id', '$preferred_date', '$preferred_time', '$notes', 'pending', NOW())";

            if (mysqli_query($conn, $sql)) {
                $success = "Booking test drive berhasil! Kami akan menghubungi Anda untuk konfirmasi.";

                // Reset form
                $_POST = array();
            } else {
                $error = "Error: " . mysqli_error($conn);
            }
        }
    }
}

// Get user's test drive history
$user_id = $_SESSION['user_id'];
$history_query = "SELECT td.*, c.name as car_name, c.image_path 
                 FROM test_drives td 
                 JOIN cars c ON td.car_id = c.id 
                 WHERE td.user_id = '$user_id' 
                 ORDER BY td.created_at DESC";
$history_result = mysqli_query($conn, $history_query);
$test_drive_history = [];
if ($history_result) {
    while ($row = mysqli_fetch_assoc($history_result)) {
        $test_drive_history[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Drive - Toyota Indonesia</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Header -->
    <header class="toyota-header">
        <div class="header-container">
            <a href="dashboard.php" class="logo">
                <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Toyota Logo" class="logo-img">
                <span class="logo-text">TOYOTA</span>
            </a>

            <nav>
                <ul class="nav-menu">
                    <li><a href="dashboard.php" class="nav-link">Beranda</a></li>
                    <li><a href="gallery.php" class="nav-link">Galeri</a></li>
                    <li><a href="test_drive.php" class="nav-link active">Test Drive</a></li>
                    <li><a href="financing_calculator.php" class="nav-link">Kalkulator</a></li>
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
            <div class="card">
                <div class="card-header">
                    <h1><i class="fas fa-calendar-check"></i> Booking Test Drive</h1>
                    <p>Jadwalkan test drive mobil Toyota impian Anda</p>
                </div>

                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" class="test-drive-form">
                        <div class="form-group">
                            <label class="form-label">Pilih Mobil</label>
                            <div class="car-selector">
                                <?php foreach ($cars as $car): ?>
                                    <div class="car-option" onclick="selectCar(<?php echo $car['id']; ?>)">
                                        <img src="<?php echo $car['image_path'] ?: 'https://via.placeholder.com/100x60?text=No+Image'; ?>"
                                            alt="<?php echo $car['name']; ?>" class="car-image">
                                        <h4><?php echo $car['name']; ?></h4>
                                        <p class="text-muted"><?php echo $car['type']; ?></p>
                                        <input type="radio" name="car_id" value="<?php echo $car['id']; ?>"
                                            style="display: none;" required>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="grid grid-2">
                            <div class="form-group">
                                <label class="form-label">Tanggal Preferensi</label>
                                <input type="date" name="preferred_date" class="form-control"
                                    min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>"
                                    required value="<?php echo $_POST['preferred_date'] ?? ''; ?>">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Waktu Preferensi</label>
                                <select name="preferred_time" class="form-control" required>
                                    <option value="">Pilih Waktu</option>
                                    <option value="09:00" <?php echo ($_POST['preferred_time'] ?? '') == '09:00' ? 'selected' : ''; ?>>09:00</option>
                                    <option value="10:00" <?php echo ($_POST['preferred_time'] ?? '') == '10:00' ? 'selected' : ''; ?>>10:00</option>
                                    <option value="11:00" <?php echo ($_POST['preferred_time'] ?? '') == '11:00' ? 'selected' : ''; ?>>11:00</option>
                                    <option value="13:00" <?php echo ($_POST['preferred_time'] ?? '') == '13:00' ? 'selected' : ''; ?>>13:00</option>
                                    <option value="14:00" <?php echo ($_POST['preferred_time'] ?? '') == '14:00' ? 'selected' : ''; ?>>14:00</option>
                                    <option value="15:00" <?php echo ($_POST['preferred_time'] ?? '') == '15:00' ? 'selected' : ''; ?>>15:00</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Catatan Tambahan (Opsional)</label>
                            <textarea name="notes" class="form-control" rows="4"
                                placeholder="Contoh: Saya ingin test drive di area kota..."><?php echo $_POST['notes'] ?? ''; ?></textarea>
                        </div>

                        <button type="submit" name="book_test_drive" class="btn btn-primary" style="width: 100%;">
                            <i class="fas fa-calendar-plus"></i> Booking Test Drive
                        </button>
                    </form>
                </div>
            </div>

            <!-- Test Drive History -->
            <?php if (!empty($test_drive_history)): ?>
                <div class="card mt-4">
                    <div class="card-header">
                        <h2><i class="fas fa-history"></i> Riwayat Test Drive</h2>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Mobil</th>
                                        <th>Tanggal</th>
                                        <th>Waktu</th>
                                        <th>Status</th>
                                        <th>Tanggal Booking</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($test_drive_history as $booking): ?>
                                        <tr>
                                            <td>
                                                <div style="display: flex; align-items: center; gap: 10px;">
                                                    <img src="<?php echo $booking['image_path'] ?: 'https://via.placeholder.com/40x30?text=No+Image'; ?>"
                                                        alt="<?php echo $booking['car_name']; ?>"
                                                        style="width: 40px; height: 30px; object-fit: cover; border-radius: 4px;">
                                                    <?php echo $booking['car_name']; ?>
                                                </div>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($booking['preferred_date'])); ?></td>
                                            <td><?php echo $booking['preferred_time']; ?></td>
                                            <td>
                                                <span class="badge badge-<?php echo $booking['status']; ?>">
                                                    <?php
                                                    $status_text = [
                                                        'pending' => 'Menunggu',
                                                        'confirmed' => 'Dikonfirmasi',
                                                        'completed' => 'Selesai',
                                                        'cancelled' => 'Dibatalkan'
                                                    ];
                                                    echo $status_text[$booking['status']] ?? $booking['status'];
                                                    ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y H:i', strtotime($booking['created_at'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="toyota-footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Toyota Indonesia</h3>
                <p>Dealer resmi Toyota dengan layanan terbaik dan kualitas terjamin.</p>
            </div>
            <div class="footer-section">
                <h3>Kontak</h3>
                <p>📞 (021) 1234-5678</p>
                <p>📱 0812-3456-7890</p>
                <p>📧 info@toyota-dealer.com</p>
            </div>
            <div class="footer-section">
                <h3>Alamat</h3>
                <p>Jl. Toyota No. 123<br>Jakarta Selatan</p>
            </div>
        </div>
        <div class="text-center mt-4" style="border-top: 1px solid #444; padding-top: 1rem;">
            <p>&copy;Toyota Indonesia. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function selectCar(carId) {
            // Remove selected class from all options
            document.querySelectorAll('.car-option').forEach(option => {
                option.classList.remove('selected');
            });

            // Add selected class to clicked option
            event.currentTarget.classList.add('selected');

            // Set the radio button value
            document.querySelector(`input[name="car_id"][value="${carId}"]`).checked = true;
        }

        // Auto-select if there's only one car
        document.addEventListener('DOMContentLoaded', function() {
            const carOptions = document.querySelectorAll('.car-option');
            if (carOptions.length === 1) {
                carOptions[0].click();
            }
        });
    </script>
</body>

</html>