<?php
// 1. Luôn bắt đầu session trước khi có thể thao tác với nó
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. Hủy (unset) tất cả các biến đã lưu trong session
session_unset();

// 3. Hủy hoàn toàn phiên làm việc (session)
session_destroy();

// 4. Chuyển hướng người dùng về trang chủ
// (Họ sẽ không còn đăng nhập nữa)
header("Location: index.php");
exit; // Dừng chạy script ngay lập tức
?>