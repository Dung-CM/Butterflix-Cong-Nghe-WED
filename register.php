<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Kết nối CSDL
require_once 'includes/db_connect.php';

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu và loại bỏ khoảng trắng thừa
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // 1. Kiểm tra rỗng
    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = "Vui lòng điền đầy đủ thông tin.";
    } 
    // 2. Kiểm tra khớp mật khẩu
    elseif ($password !== $confirm_password) {
        $error_message = "Mật khẩu xác nhận không khớp.";
    } 
    // 3. Kiểm tra độ dài (Cho phép 3 ký tự theo ý bạn)
    elseif (strlen($password) < 3) {
        $error_message = "Mật khẩu quá ngắn (tối thiểu 3 ký tự).";
    } 
    else {
        try {
            // 4. Kiểm tra xem Email hoặc Username đã tồn tại chưa
            // (Chuẩn theo SQL: bảng users, cột email, username)
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ? OR username = ?");
            $stmt->execute([$email, $username]);
            
            if ($stmt->rowCount() > 0) {
                $error_message = "Email hoặc Tên đăng nhập đã tồn tại.";
            } else {
                // 5. MÃ HÓA MẬT KHẨU (BẮT BUỘC ĐỂ BẢO MẬT & ĐĂNG NHẬP ĐƯỢC)
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // 6. Lưu vào CSDL
                // Cột trong SQL của bạn là: username, email, password, role
               $sql = "INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, 'user')";
                $stmt_insert = $pdo->prepare($sql);
                
                if ($stmt_insert->execute([$username, $email, $hashed_password])) {
                    $success_message = "Đăng ký thành công!";
                } else {
                    $error_message = "Có lỗi xảy ra khi lưu dữ liệu.";
                }
            }
        } catch (PDOException $e) {
            $error_message = "Lỗi hệ thống: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - Butterflix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="font-sans text-white h-screen w-screen overflow-hidden flex items-center justify-center">

    <video autoplay muted loop id="bg-video">
        <source src="assets/videos/background.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>

    <div class="glass-panel p-10 rounded-2xl w-full max-w-md mx-4 flex flex-col items-center shadow-2xl overflow-y-auto max-h-[90vh]">
        <img src="assets/images/logo.png" alt="Logo" class="w-20 h-20 object-contain mb-2 hover:scale-110 transition-transform duration-500">
        <h1 class="text-2xl font-bold text-yellow-400 tracking-widest mb-6">TẠO TÀI KHOẢN</h1>
        
        <?php if ($error_message): ?>
            <div class="w-full bg-red-500 bg-opacity-80 text-white p-3 rounded mb-4 text-center text-sm">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="w-full bg-green-500 bg-opacity-80 text-white p-4 rounded mb-6 text-center">
                <p class="font-bold text-lg mb-2"><?php echo $success_message; ?></p>
                <a href="login.php" class="inline-block bg-white text-green-600 font-bold px-4 py-2 rounded hover:bg-gray-100 transition">Đăng Nhập Ngay</a>
            </div>
        <?php else: ?>
            <form action="register.php" method="POST" class="w-full">
                <div class="mb-4">
                    <input type="text" name="username" placeholder="Tên hiển thị" required class="w-full p-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-500 text-white placeholder-gray-300 focus:outline-none focus:border-yellow-400 transition">
                </div>
                <div class="mb-4">
                    <input type="email" name="email" placeholder="Email" required class="w-full p-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-500 text-white placeholder-gray-300 focus:outline-none focus:border-yellow-400 transition">
                </div>
                <div class="mb-4">
                    <input type="password" name="password" placeholder="Mật khẩu (tối thiểu 3 ký tự)" required minlength="3" class="w-full p-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-500 text-white placeholder-gray-300 focus:outline-none focus:border-yellow-400 transition">
                </div>
                <div class="mb-6">
                    <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required class="w-full p-3 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-500 text-white placeholder-gray-300 focus:outline-none focus:border-yellow-400 transition">
                </div>
                <button type="submit" class="w-full bg-yellow-400 text-gray-900 font-bold py-3 rounded-lg hover:bg-yellow-300 transition transform hover:scale-105 duration-200 text-lg shadow-lg">ĐĂNG KÝ</button>
            </form>
            <div class="mt-6 text-gray-300 text-sm text-center">Đã có tài khoản? <a href="login.php" class="text-yellow-400 hover:underline font-bold ml-1">Đăng nhập</a></div>
        <?php endif; ?>
    </div>
</body>
</html>