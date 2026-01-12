<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}

include 'config.php';

// Handle user actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['delete_user'])) {
        $user_id = intval($_POST['user_id']);
        // Prevent admin from deleting themselves
        if ($user_id != $_SESSION['user_id']) {
            $sql = "DELETE FROM users WHERE id = $user_id";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['success'] = "User berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Error: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['error'] = "Tidak dapat menghapus akun sendiri!";
        }
    }
    
    if (isset($_POST['update_role'])) {
        $user_id = intval($_POST['user_id']);
        $new_role = mysqli_real_escape_string($conn, $_POST['role']);
        
        $sql = "UPDATE users SET role = '$new_role' WHERE id = $user_id";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['success'] = "Role user berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Error: " . mysqli_error($conn);
        }
    }
}

// Get all users
$users_query = "SELECT id, username, email, role, created_at, last_login FROM users ORDER BY created_at DESC";
$users_result = mysqli_query($conn, $users_query);
$users = [];
if ($users_result) {
    while ($row = mysqli_fetch_assoc($users_result)) {
        $users[] = $row;
    }
}

// Statistics
$total_users = count($users);
$total_admins = 0;
$total_customers = 0;
$today_registrations = 0;
$today = date('Y-m-d');

foreach ($users as $user) {
    if ($user['role'] == 'admin') {
        $total_admins++;
    } else {
        $total_customers++;
    }
    
    if (date('Y-m-d', strtotime($user['created_at'])) == $today) {
        $today_registrations++;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <?php include 'admin_header.php'; ?>
    
    <div class="container mx-auto px-4 py-8 mt-16">
        <h1 class="text-3xl font-bold text-gray-800 mb-8">Manajemen Pengguna</h1>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Pengguna</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo $total_users; ?></h3>
                    </div>
                    <div class="text-blue-500 text-2xl">👥</div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Admin</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo $total_admins; ?></h3>
                    </div>
                    <div class="text-green-500 text-2xl">👨‍💼</div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Customer</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo $total_customers; ?></h3>
                    </div>
                    <div class="text-purple-500 text-2xl">👤</div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Registrasi Hari Ini</p>
                        <h3 class="text-3xl font-bold text-gray-900"><?php echo $today_registrations; ?></h3>
                    </div>
                    <div class="text-orange-500 text-2xl">📈</div>
                </div>
            </div>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bergabung</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Login Terakhir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="px-6 py-4">
                                <div>
                                    <p class="font-medium text-gray-900"><?php echo htmlspecialchars($user['username']); ?></p>
                                    <p class="text-gray-500 text-sm"><?php echo htmlspecialchars($user['email']); ?></p>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <form method="POST" class="inline">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" onchange="this.form.submit()" 
                                            class="text-sm border rounded px-2 py-1 <?php echo $user['role'] == 'admin' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800'; ?>">
                                        <option value="user" <?php echo $user['role'] == 'user' ? 'selected' : ''; ?>>User</option>
                                        <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>Admin</option>
                                    </select>
                                    <input type="hidden" name="update_role" value="1">
                                </form>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                <?php echo date('d M Y', strtotime($user['created_at'])); ?>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                <?php echo $user['last_login'] ? date('d M Y H:i', strtotime($user['last_login'])) : 'Belum pernah'; ?>
                            </td>
                            <td class="px-6 py-4">
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <form method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <button type="submit" name="delete_user" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="text-gray-400">Akun saat ini</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>