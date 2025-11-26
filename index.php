<?php
// Bắt đầu session để kiểm tra
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra vai trò (role)
if (isset($_SESSION['role'])) {
    
    if ($_SESSION['role'] == 'admin') {
        // Nếu là admin, chuyển đến trang admin
        header("Location: admin/index.php");
        exit;
    } else {
        // Nếu là user, chuyển đến trang chủ
        header("Location: page/home.php");
        exit;
    }
    
} else {
    // Nếu là khách (chưa đăng nhập), cũng chuyển đến trang chủ
    header("Location: page/home.php");
    exit;
}
?>