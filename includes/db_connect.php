<?php
// ĐỊNH NGHĨA ĐƯỜNG DẪN GỐC CỦA DỰ ÁN
// (Nếu thư mục của bạn không phải là 'butterflix', hãy đổi nó ở đây)
define('BASE_URL', '/butterflix/');

// Thông tin kết nối CSDL (Database của bạn là 'butterflix')
define('DB_HOST', '127.0.0.1');    // Hoặc 'localhost'
define('DB_USERNAME', 'root');      // Tên người dùng XAMPP mặc định
define('DB_PASSWORD', '');          // Mật khẩu XAMPP mặc định là rỗng
define('DB_NAME', 'butterflix');    // Tên database của bạn

// Tạo kết nối bằng PHP Data Objects (PDO) - Bảo mật & Hiện đại
try {
    // DSN (Data Source Name)
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    // Các tùy chọn cho PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Báo lỗi khi có lỗi
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Trả về dạng mảng
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    // Khởi tạo đối tượng PDO
    $pdo = new PDO($dsn, DB_USERNAME, DB_PASSWORD, $options);
    
} catch (PDOException $e) {
    // Nếu kết nối thất bại, hiển thị lỗi và dừng lại
    die("LỖI: Không thể kết nối CSDL. " . $e->getMessage());
}

// Nếu file này được include, biến $pdo sẽ có sẵn để sử dụng.
?>