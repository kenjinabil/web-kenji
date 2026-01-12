<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.php");
    exit;
}

include 'config.php';

$success = '';
$error = '';

// Get car data
$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$car = null;

if ($car_id > 0) {
    $car_query = "SELECT * FROM cars WHERE id = $car_id";
    $car_result = mysqli_query($conn, $car_query);
    if ($car_result && mysqli_num_rows($car_result) > 0) {
        $car = mysqli_fetch_assoc($car_result);
        $specs = json_decode($car['specs'] ?? '{}', true);
        $features = json_decode($car['features'] ?? '[]', true);
    } else {
        $error = "Mobil tidak ditemukan!";
    }
} else {
    $error = "ID mobil tidak valid!";
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_car'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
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
    $image_path = $car['image_path']; // Keep existing image
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $upload_dir = 'uploads/cars/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (in_array($file_extension, $allowed_extensions)) {
            // Delete old image if exists
            if ($car['image_path'] && file_exists($car['image_path'])) {
                unlink($car['image_path']);
            }
            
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
        $sql = "UPDATE cars SET 
                name = '$name', 
                type = '$type', 
                price = '$price', 
                description = '$description', 
                specs = '$specs', 
                features = '$features', 
                image_path = '$image_path',
                updated_at = NOW()
                WHERE id = $car_id";
        
        if (mysqli_query($conn, $sql)) {
            $success = "Mobil berhasil diupdate!";
            // Refresh car data
            $car_result = mysqli_query($conn, $car_query);
            if ($car_result) {
                $car = mysqli_fetch_assoc($car_result);
                $specs = json_decode($car['specs'] ?? '{}', true);
                $features = json_decode($car['features'] ?? '[]', true);
            }
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}

if (!$car && !$error) {
    $error = "Mobil tidak ditemukan!";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mobil - Admin Toyota</title>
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
                    <h1><i class="fas fa-edit"></i> Edit Mobil</h1>
                    <p>Edit data mobil <?php echo $car ? $car['name'] : ''; ?></p>
                </div>
                
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error && !$car): ?>
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                        </div>
                        <div class="text-center">
                            <a href="admin_cars.php" class="btn btn-primary">Kembali ke Kelola Mobil</a>
                        </div>
                    <?php elseif ($car): ?>
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="form-label">Nama Mobil *</label>
                                    <input type="text" name="name" class="form-control" 
                                           value="<?php echo htmlspecialchars($car['name']); ?>" required>
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Tipe *</label>
                                    <select name="type" class="form-control" required>
                                        <option value="MPV" <?php echo $car['type'] == 'MPV' ? 'selected' : ''; ?>>MPV</option>
                                        <option value="SUV" <?php echo $car['type'] == 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                        <option value="Sedan" <?php echo $car['type'] == 'Sedan' ? 'selected' : ''; ?>>Sedan</option>
                                        <option value="Hatchback" <?php echo $car['type'] == 'Hatchback' ? 'selected' : ''; ?>>Hatchback</option>
                                        <option value="Sport" <?php echo $car['type'] == 'Sport' ? 'selected' : ''; ?>>Sport</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Harga (Rp) *</label>
                                <input type="number" name="price" class="form-control" 
                                       value="<?php echo $car['price']; ?>" min="0" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Deskripsi *</label>
                                <textarea name="description" class="form-control" rows="3" required><?php echo htmlspecialchars($car['description']); ?></textarea>
                            </div>

                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="form-label">Mesin</label>
                                    <input type="text" name="engine" class="form-control" 
                                           value="<?php echo $specs['mesin'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Transmisi</label>
                                    <input type="text" name="transmission" class="form-control" 
                                           value="<?php echo $specs['transmisi'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Tenaga</label>
                                    <input type="text" name="power" class="form-control" 
                                           value="<?php echo $specs['tenaga'] ?? ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label class="form-label">Bahan Bakar</label>
                                    <input type="text" name="fuel" class="form-control" 
                                           value="<?php echo $specs['bahan_bakar'] ?? ''; ?>">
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
                                                <?php echo in_array($feature, $features) ? 'checked' : ''; ?>>
                                            <span><?php echo $feature; ?></span>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Gambar Mobil</label>
                                <?php if ($car['image_path']): ?>
                                <div style="margin-bottom: 1rem;">
                                    <img src="<?php echo $car['image_path']; ?>" 
                                         alt="<?php echo $car['name']; ?>" 
                                         style="max-width: 200px; border-radius: 8px;">
                                    <div class="text-muted" style="font-size: 0.85rem; margin-top: 0.5rem;">
                                        Gambar saat ini
                                    </div>
                                </div>
                                <?php endif; ?>
                                <input type="file" name="image" accept="image/*" class="form-control">
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar</small>
                            </div>

                            <div class="form-actions">
                                <a href="admin_cars.php" class="btn btn-secondary">Batal</a>
                                <button type="submit" name="update_car" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Mobil
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <style>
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
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 2rem;
        }
        
        .btn-secondary {
            background: #6b7280;
            color: white;
        }
    </style>
</body>
</html>