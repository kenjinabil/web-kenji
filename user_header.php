<?php
// user_header.php - Header untuk user biasa (bukan admin)
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        .user-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        
        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .logo-img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ffcc00;
        }
        
        .logo-text {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 1px;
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
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: #ffcc00;
            background: rgba(255, 204, 0, 0.1);
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #ffcc00 0%, #ffd700 100%);
            color: #1b1b1b;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #ffd700 0%, #ffcc00 100%);
            transform: translateY(-2px);
        }
        
        .user-info {
            color: #ffcc00;
            margin-right: 15px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <header class="user-header">
        <div class="header-container">
            <a href="dashboard.php" class="logo">
                <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" alt="Toyota Logo" class="logo-img">
                <span class="logo-text">TOYOTA</span>
            </a>
            
            <nav>
                <ul class="nav-menu">
                    <li><a href="dashboard.php" class="nav-link">Beranda</a></li>
                    <li><a href="gallery.php" class="nav-link">Galeri</a></li>
                    <li><a href="test_drive.php" class="nav-link">Test Drive</a></li>
                    <li><a href="financing_calculator.php" class="nav-link active">Kalkulator</a></li>
                    <li><a href="messages.php" class="nav-link">Kontak</a></li>
                    <li>
                        <span class="user-info">
                            <i class="fas fa-user"></i> 
                            <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'User'; ?>
                        </span>
                    </li>
                    <li><a href="logout.php" class="btn btn-primary">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a></li>
                </ul>
            </nav>
        </div>
    </header>
</body>
</html>