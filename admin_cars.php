<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';
// Enable strict error reporting for mysqli but handle via try-catch to avoid HTTP 500
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$success = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_car'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $type = mysqli_real_escape_string($conn, $_POST['type']);
        // Normalize price input (remove thousand separators/any non-digit)
        $rawPrice = $_POST['price'] ?? '';
        $normalizedPrice = preg_replace('/[^0-9]/', '', (string)$rawPrice);
        $priceInt = $normalizedPrice === '' ? 0 : (int)$normalizedPrice;
        // Guard against DB column range overflow (common: INT or DECIMAL(10,2) -> max 99,999,999)
        $maxInt = 2147483647; // signed INT cap
        $maxDecimalNoFrac = 99999999; // DECIMAL(10,2) common pattern
        if ($priceInt > $maxInt || $priceInt > $maxDecimalNoFrac) {
            $error = "Harga terlalu besar untuk disimpan. Gunakan angka maksimal 99.999.999 atau hubungi admin DB untuk memperbesar kolom harga.";
        }
        $price = mysqli_real_escape_string($conn, (string)$priceInt);
        $description = mysqli_real_escape_string($conn, $_POST['description']);
        
        // Handle specs
        $specs_array = [
            'mesin' => $_POST['engine'] ?? '',
            'transmisi' => $_POST['transmission'] ?? '',
            'tenaga' => $_POST['power'] ?? '',
            'bahan_bakar' => $_POST['fuel'] ?? '',
            'kapasitas' => $_POST['capacity'] ?? ''
        ];
        $specs = mysqli_real_escape_string($conn, json_encode($specs_array, JSON_UNESCAPED_UNICODE));
        
        // Handle features
        $features_array = isset($_POST['features']) ? $_POST['features'] : [];
        $features = mysqli_real_escape_string($conn, json_encode($features_array, JSON_UNESCAPED_UNICODE));
        
        // Handle image upload
        $image_path = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $upload_dir = 'uploads/cars/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_extension, $allowed_extensions)) {
                $filename = uniqid() . '.' . $file_extension;
                $target_path = $upload_dir . $filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $target_path)) {
                    $image_path = $target_path;
                } else {
                    $error = "Gagal mengupload gambar!";
                }
            } else {
                $error = "Format file tidak didukung! Gunakan JPG, PNG, GIF, atau WebP.";
            }
        }
        
        if (empty($error)) {
            $sql = "INSERT INTO cars (name, type, price, description, specs, features, image_path, status, created_at) 
                    VALUES ('$name', '$type', '$price', '$description', '$specs', '$features', '$image_path', 'available', NOW())";
            try {
                mysqli_query($conn, $sql);
                $success = "Mobil berhasil ditambahkan!";
                // Reset form
                $_POST = array();
            } catch (mysqli_sql_exception $e) {
                $error = "Error DB saat menambahkan mobil: " . $e->getMessage();
            }
        }
    }
    
    if (isset($_POST['update_status'])) {
        $car_id = intval($_POST['car_id']);
        $new_status = mysqli_real_escape_string($conn, $_POST['status']);
        
        $sql = "UPDATE cars SET status = '$new_status', updated_at = NOW() WHERE id = $car_id";
        try {
            mysqli_query($conn, $sql);
            $success = "Status mobil berhasil diupdate!";
        } catch (mysqli_sql_exception $e) {
            $error = "Error DB saat update status: " . $e->getMessage();
        }
    }
    
    if (isset($_POST['delete_car'])) {
        $car_id = intval($_POST['car_id']);
        
        // Get image path first
        $get_sql = "SELECT image_path FROM cars WHERE id = $car_id";
        try {
            $result = mysqli_query($conn, $get_sql);
        } catch (mysqli_sql_exception $e) {
            $error = "Error DB saat mengambil data gambar: " . $e->getMessage();
            $result = false;
        }
        if ($result && $row = mysqli_fetch_assoc($result)) {
            // Delete image file if exists
            if ($row['image_path'] && file_exists($row['image_path'])) {
                unlink($row['image_path']);
            }
        }
        
        $sql = "DELETE FROM cars WHERE id = $car_id";
        try {
            mysqli_query($conn, $sql);
            $success = "Mobil berhasil dihapus!";
        } catch (mysqli_sql_exception $e) {
            $error = "Tidak bisa menghapus mobil karena relasi data (misal ada jadwal test drive terkait). Hapus data terkait terlebih dahulu. Detail: " . $e->getMessage();
        }
    }
}

// Get all cars
$cars_query = "SELECT * FROM cars ORDER BY created_at DESC";
try {
    $cars_result = mysqli_query($conn, $cars_query);
} catch (mysqli_sql_exception $e) {
    $error = "Error DB saat mengambil data mobil: " . $e->getMessage();
    $cars_result = false;
}
$cars = [];
if ($cars_result) {
    while ($row = mysqli_fetch_assoc($cars_result)) {
        $cars[] = $row;
    }
}

// Statistics
$total_cars = count($cars);
$available_cars = 0;
$sold_cars = 0;
$maintenance_cars = 0;

foreach ($cars as $car) {
    switch ($car['status']) {
        case 'available': $available_cars++; break;
        case 'sold': $sold_cars++; break;
        case 'maintenance': $maintenance_cars++; break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Mobil - Admin Toyota</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
                    <li><a href="admin_dashboard.php" class="nav-link">Dashboard</a></li>
                    <li><a href="admin_cars.php" class="nav-link active">Mobil</a></li>
                    <li><a href="admin_users.php" class="nav-link">User</a></li>
                    <li><a href="admin_test_drive.php" class="nav-link">Test Drive</a></li>
                    <li><a href="admin_messages.php" class="nav-link">Pesan</a></li>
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
                    <h1><i class="fas fa-car"></i> Kelola Mobil Toyota</h1>
                    <p>Kelola semua data mobil di showroom</p>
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

                    <!-- Action Buttons -->
                    <div class="action-bar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                        <div>
                            <button onclick="openModal()" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Mobil Baru
                            </button>
                        </div>
                        
                        <!-- Statistics -->
                        <div style="display: flex; gap: 1rem;">
                            <div class="stat-badge" style="background: #10b981;">
                                <span class="stat-number"><?php echo $available_cars; ?></span>
                                <span class="stat-label">Tersedia</span>
                            </div>
                            <div class="stat-badge" style="background: #ef4444;">
                                <span class="stat-number"><?php echo $sold_cars; ?></span>
                                <span class="stat-label">Terjual</span>
                            </div>
                            <div class="stat-badge" style="background: #f59e0b;">
                                <span class="stat-number"><?php echo $maintenance_cars; ?></span>
                                <span class="stat-label">Maintenance</span>
                            </div>
                        </div>
                    </div>

                    <!-- Cars Table -->
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Gambar</th>
                                    <th>Nama Mobil</th>
                                    <th>Tipe</th>
                                    <th>Harga</th>
                                    <th>Status</th>
                                    <th>Tanggal Ditambah</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($cars)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center">
                                            <i class="fas fa-car fa-2x mb-2" style="color: #6b7280;"></i>
                                            <p>Belum ada mobil yang ditambahkan</p>
                                            <button onclick="openModal()" class="btn btn-primary mt-2">
                                                <i class="fas fa-plus"></i> Tambah Mobil Pertama
                                            </button>
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($cars as $car): 
                                        $specs = json_decode($car['specs'] ?? '{}', true);
                                        $features = json_decode($car['features'] ?? '[]', true);
                                    ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo $car['image_path'] ?: 'https://via.placeholder.com/60x40?text=No+Image'; ?>" 
                                                 alt="<?php echo $car['name']; ?>" 
                                                 style="width: 60px; height: 40px; object-fit: cover; border-radius: 6px;">
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo $car['name']; ?></strong>
                                                <div class="text-muted" style="font-size: 0.85rem; max-width: 200px;">
                                                    <?php echo strlen($car['description']) > 50 ? substr($car['description'], 0, 50) . '...' : $car['description']; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: #e5e7eb; color: #374151;">
                                                <?php echo $car['type']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>Rp <?php echo number_format($car['price'], 0, ',', '.'); ?></strong>
                                        </td>
                                        <td>
                                            <form method="POST" class="status-form">
                                                <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                                <select name="status" onchange="this.form.submit()" 
                                                        class="form-control status-select 
                                                            <?php echo $car['status'] == 'available' ? 'status-available' : 
                                                                  ($car['status'] == 'sold' ? 'status-sold' : 'status-maintenance'); ?>">
                                                    <option value="available" <?php echo $car['status'] == 'available' ? 'selected' : ''; ?>>Tersedia</option>
                                                    <option value="sold" <?php echo $car['status'] == 'sold' ? 'selected' : ''; ?>>Terjual</option>
                                                    <option value="maintenance" <?php echo $car['status'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </td>
                                        <td>
                                            <?php echo date('d/m/Y', strtotime($car['created_at'])); ?>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 0.5rem;">
                                                <button onclick="viewCarDetails(<?php echo $car['id']; ?>)" 
                                                        class="btn btn-warning btn-sm" title="Lihat Detail">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <a href="edit_car.php?id=<?php echo $car['id']; ?>" 
                                                   class="btn btn-primary btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil <?php echo $car['name']; ?>?');" 
                                                      style="display: inline;">
                                                    <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                                    <button type="submit" name="delete_car" class="btn btn-danger btn-sm" title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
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
        </div>
    </main>

    <!-- Add Car Modal -->
    <div id="addCarModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 800px;">
            <div class="modal-header">
                <h3><i class="fas fa-plus"></i> Tambah Mobil Baru</h3>
                <button type="button" onclick="closeModal()" class="close-btn">&times;</button>
            </div>
            <div class="modal-body">
                <form method="POST" enctype="multipart/form-data" id="addCarForm">
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Nama Mobil *</label>
                            <input type="text" name="name" class="form-control" 
                                   placeholder="Toyota Veloz" required
                                   value="<?php echo $_POST['name'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Tipe *</label>
                            <select name="type" class="form-control" required>
                                <option value="">Pilih Tipe</option>
                                <option value="MPV" <?php echo ($_POST['type'] ?? '') == 'MPV' ? 'selected' : ''; ?>>MPV</option>
                                <option value="SUV" <?php echo ($_POST['type'] ?? '') == 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                <option value="Sedan" <?php echo ($_POST['type'] ?? '') == 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                                <option value="Hatchback" <?php echo ($_POST['type'] ?? '') == 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                                <option value="Sport" <?php echo ($_POST['type'] ?? '') == 'Sport' ? 'selected' : ''; ?>>Sport</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Harga (Rp) *</label>
                        <input type="number" name="price" class="form-control" 
                               placeholder="300000000" min="0" required
                               value="<?php echo $_POST['price'] ?? ''; ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi *</label>
                        <textarea name="description" class="form-control" rows="3" 
                                  placeholder="Deskripsi lengkap mobil..." required><?php echo $_POST['description'] ?? ''; ?></textarea>
                    </div>

                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Mesin</label>
                            <input type="text" name="engine" class="form-control" 
                                   placeholder="1.5L Dual VVT-i"
                                   value="<?php echo $_POST['engine'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Transmisi</label>
                            <input type="text" name="transmission" class="form-control" 
                                   placeholder="Manual 6-speed"
                                   value="<?php echo $_POST['transmission'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Tenaga</label>
                            <input type="text" name="power" class="form-control" 
                                   placeholder="104 HP"
                                   value="<?php echo $_POST['power'] ?? ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Bahan Bakar</label>
                            <input type="text" name="fuel" class="form-control" 
                                   placeholder="15.8 km/l"
                                   value="<?php echo $_POST['fuel'] ?? ''; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Fitur</label>
                        <div class="features-grid">
                            <?php 
                            $all_features = [
                                'AC Dual Zone', 'Power Steering', 'Smart Entry', 'Push Start',
                                'LED Headlamps', 'Touchscreen Audio', 'Airbag', 'ABS',
                                'Power Windows', 'Central Lock', 'Rear Camera', 'Parking Sensor',
                                'Leather Seats', 'Sunroof', 'Cruise Control', 'Keyless Entry'
                            ];
                            ?>
                            <div class="grid grid-4">
                                <?php foreach ($all_features as $feature): ?>
                                <label class="feature-checkbox">
                                    <input type="checkbox" name="features[]" value="<?php echo $feature; ?>"
                                        <?php echo (isset($_POST['features']) && in_array($feature, $_POST['features'])) ? 'checked' : ''; ?>>
                                    <span><?php echo $feature; ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Gambar Mobil</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        <small class="text-muted">Format: JPG, PNG, GIF, WebP (Maks. 2MB)</small>
                    </div>

                    <div class="form-actions">
                        <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                        <button type="submit" name="add_car" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Mobil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Car Details Modal -->
    <div id="carDetailsModal" class="modal" style="display: none;">
        <div class="modal-content" style="max-width: 600px;">
            <div class="modal-header">
                <h3><i class="fas fa-info-circle"></i> Detail Mobil</h3>
                <button type="button" onclick="closeDetailsModal()" class="close-btn">&times;</button>
            </div>
            <div class="modal-body" id="carDetailsContent">
                <!-- Content will be loaded by JavaScript -->
            </div>
        </div>
    </div>

    <style>
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .stat-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            border-radius: 10px;
            color: white;
            min-width: 80px;
        }
        
        .stat-number {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .stat-label {
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }
        
        .status-form {
            display: inline;
        }
        
        .status-select {
            min-width: 120px;
            border: 2px solid;
        }
        
        .status-available {
            border-color: #10b981 !important;
            background: #d1fae5;
        }
        
        .status-sold {
            border-color: #ef4444 !important;
            background: #fee2e2;
        }
        
        .status-maintenance {
            border-color: #f59e0b !important;
            background: #fef3c7;
        }
        
        .features-grid {
            max-height: 200px;
            overflow-y: auto;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 1rem;
        }
        
        .feature-checkbox {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .feature-checkbox:hover {
            background: #f3f4f6;
        }
        
        .feature-checkbox input[type="checkbox"] {
            margin: 0;
        }
        
        .btn-sm {
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        
        /* Modal Styles */
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 20px;
        }
        
        .modal-content {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .close-btn {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 1.5rem;
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
    </style>

    <script>
        // Modal functions
        function openModal() {
            document.getElementById('addCarModal').style.display = 'flex';
        }
        
        function closeModal() {
            document.getElementById('addCarModal').style.display = 'none';
            document.getElementById('addCarForm').reset();
        }
        
        function closeDetailsModal() {
            document.getElementById('carDetailsModal').style.display = 'none';
        }
        
        // View car details
        function viewCarDetails(carId) {
            fetch('get_car_details.php?id=' + carId)
                .then(response => response.json())
                .then(car => {
                    const specs = JSON.parse(car.specs || '{}');
                    const features = JSON.parse(car.features || '[]');
                    
                    let specsHTML = '';
                    for (const [key, value] of Object.entries(specs)) {
                        if (value) {
                            specsHTML += `
                                <div class="spec-item">
                                    <strong>${key}:</strong> ${value}
                                </div>
                            `;
                        }
                    }
                    
                    let featuresHTML = '';
                    features.forEach(feature => {
                        featuresHTML += `<div class="feature-item">✓ ${feature}</div>`;
                    });
                    
                    document.getElementById('carDetailsContent').innerHTML = `
                        <div class="car-details">
                            <div class="car-image" style="text-align: center; margin-bottom: 1.5rem;">
                                <img src="${car.image_path || 'https://via.placeholder.com/300x200?text=No+Image'}" 
                                     alt="${car.name}" style="max-width: 100%; border-radius: 8px;">
                            </div>
                            
                            <div class="car-info">
                                <h4>${car.name}</h4>
                                <p><strong>Tipe:</strong> ${car.type}</p>
                                <p><strong>Harga:</strong> Rp ${parseInt(car.price).toLocaleString('id-ID')}</p>
                                <p><strong>Status:</strong> 
                                    <span class="badge ${car.status == 'available' ? 'badge-pending' : 
                                                         car.status == 'sold' ? 'badge-cancelled' : 'badge-confirmed'}">
                                        ${car.status == 'available' ? 'Tersedia' : 
                                          car.status == 'sold' ? 'Terjual' : 'Maintenance'}
                                    </span>
                                </p>
                                <p><strong>Deskripsi:</strong> ${car.description}</p>
                            </div>
                            
                            ${specsHTML ? `
                            <div class="car-specs" style="margin-top: 1.5rem;">
                                <h5>Spesifikasi Teknis</h5>
                                <div class="specs-grid">
                                    ${specsHTML}
                                </div>
                            </div>
                            ` : ''}
                            
                            ${featuresHTML ? `
                            <div class="car-features" style="margin-top: 1.5rem;">
                                <h5>Fitur</h5>
                                <div class="features-list">
                                    ${featuresHTML}
                                </div>
                            </div>
                            ` : ''}
                        </div>
                    `;
                    
                    document.getElementById('carDetailsModal').style.display = 'flex';
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading car details');
                });
        }
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            const addModal = document.getElementById('addCarModal');
            const detailsModal = document.getElementById('carDetailsModal');
            
            if (event.target === addModal) {
                closeModal();
            }
            if (event.target === detailsModal) {
                closeDetailsModal();
            }
        }
        
        // Prevent form submission from closing modal
        document.getElementById('addCarForm').addEventListener('submit', function(e) {
            // Form will submit normally, modal will be closed by PHP redirect
        });
    </script>
</body>
</html>