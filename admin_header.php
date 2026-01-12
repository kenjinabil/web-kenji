<!DOCTYPE html>
<html>
<head>
    <style>
        .admin-header {
            background: linear-gradient(135deg, #1b1b1b 0%, #2d2d2d 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .nav-link {
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <header class="admin-header fixed w-full top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-4">
                    <a href="admin_dashboard.php" class="flex items-center space-x-2 text-white">
                        <img src="https://i.pinimg.com/736x/da/bd/e1/dabde1561829c1683be88b02e3bb4a99.jpg" 
                             alt="Toyota Logo" class="w-8 h-8 rounded-full">
                        <span class="font-bold text-lg">TOYOTA ADMIN</span>
                    </a>
                </div>
                
                <nav class="hidden md:flex space-x-6">
                    <a href="admin_dashboard.php" class="nav-link text-white hover:text-yellow-400 transition">
                        <i class="fas fa-tachometer-alt mr-1"></i>Dashboard
                    </a>
                    <a href="admin_cars.php" class="nav-link text-white hover:text-yellow-400 transition">
                        <i class="fas fa-car mr-1"></i>Manajemen Mobil
                    </a>
                    <a href="admin_users.php" class="nav-link text-white hover:text-yellow-400 transition">
                        <i class="fas fa-users mr-1"></i>Manajemen User
                    </a>
                    <a href="admin_test_drive.php" class="nav-link text-white hover:text-yellow-400 transition">
                        <i class="fas fa-calendar-check mr-1"></i>Test Drive
                    </a>
                    <a href="messages.php" class="nav-link text-white hover:text-yellow-400 transition">
                        <i class="fas fa-envelope mr-1"></i>Pesan
                    </a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <div class="text-white text-sm">
                        <i class="fas fa-user-shield mr-1"></i>Administrator
                    </div>
                    <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition flex items-center">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </header>
</body>
</html>