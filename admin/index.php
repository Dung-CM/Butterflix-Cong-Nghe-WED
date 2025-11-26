<?php
// 1. BẮT ĐẦU SESSION VÀ BẢO VỆ
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. KIỂM TRA QUYỀN ADMIN
// Nếu session 'role' không tồn tại HOẶC không phải là 'admin'
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    // Tống cổ về trang chủ
    // (Chúng ta cần dùng BASE_URL đã định nghĩa)
    include '../includes/db_connect.php'; // Để lấy BASE_URL
    header("Location: " . BASE_URL . "page/home.php");
    exit;
}

// 3. KẾT NỐI VÀ INCLUDE HEADER (HEADER CỦA ADMIN)
// (Giả sử bạn đã có file admin_header.php và admin_footer.php)
include '../includes/db_connect.php';
include '../includes/admin_header.php'; // File này bạn tự tạo nhé
?>

<main class="container mx-auto p-6">
    <h1 class="text-3xl font-bold text-yellow-400 mb-6">
        Chào mừng, <?php echo htmlspecialchars($_SESSION['username']); ?>!
    </h1>
    <div class="bg-gray-800 p-6 rounded-lg shadow-lg">
        <p class="text-lg">Đây là trang quản trị (Admin Dashboard). Bạn có quyền cao nhất.</p>
        <p class="mt-4">Từ đây, chúng ta sẽ xây dựng các chức năng:</p>
        <ul class="list-disc list-inside mt-2 text-yellow-400">
            <li>Quản lý Thể loại (Genres)</li>
            <li>Quản lý Phim (Movies & Series)</li>
            <li>Quản lý Người dùng (Users)</li>
        </ul>
    </div>
</main>

<?php
include '../includes/admin_footer.php'; // File này bạn tự tạo nhé
?>