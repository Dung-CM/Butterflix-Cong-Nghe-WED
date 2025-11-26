<?php
// (Giả sử file gọi nó đã kiểm tra session và quyền admin)

// Đảm bảo BASE_URL đã được định nghĩa
if (!defined('BASE_URL')) {
    // Nếu chưa, định nghĩa nó (mặc dù db_connect.php nên làm việc này)
    define('BASE_URL', '/butterflix/');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Butterflix</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <base href="<?php echo BASE_URL; ?>">
    
</head>
<body class="bg-gray-900 text-white font-sans">

    <header class="bg-gray-800 shadow-xl border-b-2 border-yellow-400">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="admin/index.php" class="text-2xl font-bold text-yellow-400">
                BUTTERFLIX [ADMIN]
            </a>
            
            <div class="flex space-x-4 text-md">
                <a href="admin/index.php" class="hover:text-yellow-400 transition">Dashboard</a>
                <a href="admin/manage_genres.php" class="hover:text-yellow-400 transition">Thể Loại</a>
                <a href="admin/manage_movies.php" class="hover:text-yellow-400 transition">Phim Lẻ</a>
                <a href="admin/manage_series.php" class="hover:text-yellow-400 transition">Phim Bộ</a>
                <a href="admin/manage_users.php" class="hover:text-yellow-400 transition">Người Dùng</a>
            </div>
            
            <div class="flex items-center space-x-4">
                <a href="page/home.php" target="_blank" class="text-sm bg-gray-700 px-3 py-2 rounded hover:bg-gray-600 transition">
                    Xem Trang Chính ↗
                </a>
                
                <span class="text-gray-300">
                    <strong class="text-yellow-400">
                        <?php echo htmlspecialchars($_SESSION['username']); ?>
                    </strong>
                </span>
                
                <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-red-400 transition">
                    Đăng Xuất
                </a>
            </div>
        </nav>
    </header>

    <div class="container mx-auto px-6 py-8">