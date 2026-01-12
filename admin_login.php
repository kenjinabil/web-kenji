<?php
session_start();
include 'config.php';

// Redirect jika sudah login sebagai admin
if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'admin') {
    header("Location: admin_dashboard.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    // Cek apakah user adalah admin
    $sql = "SELECT * FROM users WHERE (username = '$username' OR email = '$username') AND role = 'admin'";
    $result = mysqli_query($conn, $sql);
    
    if ($result && mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['admin_logged_in'] = true;
            
            // Update last login
            $update_sql = "UPDATE users SET last_login = NOW() WHERE id = " . $user['id'];
            mysqli_query($conn, $update_sql);
            
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username/Email tidak ditemukan atau bukan admin!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Toyota Indonesia</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-login-page {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .admin-login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 400px;
        }
        
        .admin-login-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            padding: 2rem;
            text-align: center;
            color: white;
        }
        
        .admin-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 1rem;
        }
        
        .admin-logo-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffcc00;
        }
        
        .admin-logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: #ffcc00;
        }
        
        .admin-login-body {
            padding: 2rem;
        }
        
        .admin-warning {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        
        .admin-warning i {
            color: #d97706;
            margin-right: 8px;
        }
        
        .back-to-main {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-to-main a {
            color: #6b7280;
            text-decoration: none;
            font-size: 0.9rem;
        }
        
        .back-to-main a:hover {
            color: #1b1b1b;
        }
    </style>
</head>
<body class="admin-login-page">
    <div class="admin-login-card">
        <div class="admin-login-header">
            <div class="admin-logo">
                <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" 
                     alt="Toyota Admin" class="admin-logo-img">
                <span class="admin-logo-text">TOYOTA ADMIN</span>
            </div>
            <p>Login untuk Staff Administrasi</p>
        </div>
        
        <div class="admin-login-body">
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="admin-warning">
                <i class="fas fa-shield-alt"></i>
                <strong>Area Terbatas</strong>
                <p style="margin: 0.5rem 0 0 0; font-size: 0.9rem;">
                    Hanya untuk staff administrasi Toyota
                </p>
            </div>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label class="form-label">Username atau Email</label>
                    <input type="text" name="username" class="form-control" 
                           placeholder="Masukkan username atau email" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" 
                           placeholder="Masukkan password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-sign-in-alt"></i> Login sebagai Admin
                </button>
            </form>
            
            <div class="back-to-main">
                <a href="index.php">
                    <i class="fas fa-arrow-left"></i> Kembali ke Website Utama
                </a>
            </div>
            
            <!-- Demo Accounts Info -->
            <div style="margin-top: 2rem; padding: 1rem; background: #f8fafc; border-radius: 8px; font-size: 0.85rem;">
                <strong>Demo Accounts:</strong><br>
                • Username: <code>admin</code> / Password: <code>admin123</code><br>
                • Atau gunakan akun admin yang sudah dibuat
            </div>
        </div>
    </div>

    <script>
        // Focus on username field
        document.querySelector('input[name="username"]').focus();
    </script>
</body>
</html>