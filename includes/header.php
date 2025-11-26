<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Đảm bảo BASE_URL
if (!defined('BASE_URL')) {
    define('BASE_URL', '/butterflix/');
}
// LẤY THỂ LOẠI CHO NAVBAR
$header_genres = [];
try {
    if (isset($pdo)) {
        $stmt_genres = $pdo->query("SELECT genre_id, name FROM genres ORDER BY name ASC");
        $header_genres = $stmt_genres->fetchAll();
    }
} catch (PDOException $e) { /* Bỏ qua */ }
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Butterflix - Web Phim</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <base href="<?php echo BASE_URL; ?>">
    <script src="assets/js/main.js" defer></script>
</head>
<body class="bg-gray-900 text-white font-sans">
    <header class="bg-gray-800 shadow-xl">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            
            <a href="index.php" class="flex items-center">
                <img src="assets/images/logo.png" 
                     alt="Butterflix Logo" 
                     class="h-20 w-auto object-contain hover:scale-105 transition-transform duration-300">
                
                <span class="text-3xl font-bold text-yellow-400 tracking-wide">
                    BUTTERFLIX
                </span>
            </a>
            
            <div class="flex space-x-6 text-lg items-center">
                <a href="page/home.php" class="hover:text-yellow-400 transition">Trang Chủ</a>
                <a href="page/filter.php?type=movie" class="hover:text-yellow-400 transition font-medium">Phim Lẻ</a>
                <a href="page/filter.php?type=series" class="hover:text-yellow-400 transition font-medium">Phim Bộ</a>
                <a href="page/filter.php?sort=views" class="hover:text-yellow-400 transition font-medium whitespace-nowrap">Xem Nhiều</a>
                <a href="page/filter.php?sort=rating" class="hover:text-yellow-400 transition font-medium whitespace-nowrap">Top Đánh Giá</a>
                <div class="relative">
                    <a href="#" id="genre-button" class="hover:text-yellow-400 transition">Thể Loại</a>
                    <div id="genre-dropdown" class="absolute z-50 left-0 mt-2 w-56 bg-gray-800 rounded-lg shadow-lg hidden border border-gray-700">
                        <div class="py-2">
                            <?php foreach ($header_genres as $genre): ?>
                                <a href="page/genre_page.php?id=<?php echo $genre['genre_id']; ?>" 
                                   class="block px-4 py-2 text-white hover:bg-yellow-400 hover:text-gray-900">
                                    <?php echo htmlspecialchars($genre['name']); ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                    <a href="admin/index.php" class="text-red-400 font-semibold hover:text-red-300 transition">Quản Trị (Admin)</a>
                <?php endif; ?>
            </div>
            
            <div class="flex items-center space-x-4">
                
                <form action="page/search.php" method="GET" class="relative">
                    <input type="text" name="query" placeholder="Tìm kiếm phim..." 
                           class="bg-gray-700 text-white text-sm px-4 py-2 pr-10 rounded-full 
                                  focus:outline-none focus:bg-gray-600 focus:border-yellow-400 border border-transparent"
                           required>
                    <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-yellow-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </form>

                <?php if (isset($_SESSION['user_id'])): ?>
                    
                    <?php
                        // Kiểm tra nếu biến $pdo chưa có thì kết nối lại (đề phòng)
                        if (!isset($pdo)) {
                            // Dùng đường dẫn tuyệt đối __DIR__ để tránh lỗi khi include từ thư mục con
                            require_once __DIR__ . '/db_connect.php'; 
                        }
                        
                        // Lấy avatar của user đang đăng nhập
                        $stmt_nav = $pdo->prepare("SELECT avatar_url, username, role FROM users WHERE user_id = ?");
                        $stmt_nav->execute([$_SESSION['user_id']]);
                        $user_nav = $stmt_nav->fetch();
                        
                        // Nếu chưa có avatar thì dùng ảnh mặc định
                        $nav_avatar = !empty($user_nav['avatar_url']) ? $user_nav['avatar_url'] : 'assets/images/default-avatar.png';
                        
                        // Xử lý đường dẫn tương đối: Nếu đang ở trang Admin (thư mục con), phải lùi ra ngoài (../)
                        // Cách kiểm tra đơn giản: Nếu URL hiện tại có chứa chữ 'admin/'
                        if (strpos($_SERVER['REQUEST_URI'], '/admin/') !== false && strpos($nav_avatar, 'http') === false) {
                            $nav_avatar = '../' . $nav_avatar;
                        }
                    ?>

                    <div class="relative group z-50 ml-4">
                        <button class="flex items-center space-x-2 focus:outline-none py-2">
                            <img src="<?php echo htmlspecialchars($nav_avatar); ?>" 
                                 class="w-10 h-10 rounded-full object-cover border-2 border-yellow-400 hover:scale-110 transition shadow-lg">
                            <span class="text-white font-medium hidden md:block group-hover:text-yellow-400 transition">
                                <?php echo htmlspecialchars($user_nav['username']); ?>
                            </span>
                            <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform group-hover:rotate-180"></i>
                        </button>
                        
                        <div class="absolute right-0 mt-2 w-48 bg-gray-800 rounded-lg shadow-2xl py-2 invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 transform origin-top-right border border-gray-700">
                            
                            <?php if ($user_nav['role'] == 'admin'): ?>
                                <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>admin/index.php" class="block px-4 py-2 text-red-400 hover:bg-gray-700 font-bold border-b border-gray-700">
                                    <i class="fas fa-cogs mr-2"></i> Trang Admin
                                </a>
                            <?php endif; ?>

                            <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>page/profile.php" class="block px-4 py-2 text-gray-200 hover:bg-gray-700 hover:text-yellow-400 transition">
                                <i class="fas fa-user-circle mr-2"></i> Hồ sơ cá nhân
                            </a>
                            
                            <a href="<?php echo defined('BASE_URL') ? BASE_URL : ''; ?>logout.php" class="block px-4 py-2 text-gray-200 hover:bg-red-600 hover:text-white transition mt-1">
                                <i class="fas fa-sign-out-alt mr-2"></i> Đăng xuất
                            </a>
                        </div>
                    </div>

                <?php else: ?>
                    <a href="login.php" class="text-gray-300 hover:text-white font-medium transition">Đăng nhập</a>
                    <a href="register.php" class="bg-yellow-400 text-gray-900 px-4 py-2 rounded-lg font-bold hover:bg-yellow-300 transition shadow-lg transform hover:scale-105">
                        Đăng ký
                    </a>
                <?php endif; ?>
            </div>
        </nav>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
            <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
             <link rel="stylesheet" href="assets/css/custom.css">
    </header>