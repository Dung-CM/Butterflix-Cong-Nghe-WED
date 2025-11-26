<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Kết nối CSDL
require_once 'includes/db_connect.php';

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $error_message = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        try {
            // 1. Lấy thông tin user từ CSDL dựa theo username
            // Chuẩn theo SQL: chọn cột user_id, username, password, role
           $sql = "SELECT user_id, username, password_hash, role FROM users WHERE username = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            // 2. KIỂM TRA MẬT KHẨU
            // password_verify so sánh mật khẩu nhập vào (123) với mã hóa trong CSDL ($2y$10$...)
          if ($user && password_verify($password, $user['password_hash'])) {
                
                // ĐÚNG -> Lưu session
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                
                // 3. Chuyển hướng (Dùng đường dẫn tương đối cho an toàn nếu chưa set BASE_URL)
                if ($_SESSION['role'] == 'admin') {
                    header("Location: admin/index.php");
                } else {
                    header("Location: page/home.php");
                }
                exit;
                
            } else {
                $error_message = "Tên đăng nhập hoặc mật khẩu không chính xác.";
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
    <title>Đăng Nhập - Butterflix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="font-sans text-white h-screen w-screen overflow-hidden flex items-center justify-center">

    <video autoplay muted loop id="bg-video">
        <source src="assets/videos/background.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>

    <div class="glass-panel p-10 rounded-2xl w-full max-w-md mx-4 flex flex-col items-center shadow-2xl">
        <img src="assets/images/logo.png" alt="Logo" class="w-24 h-24 object-contain mb-4 hover:scale-110 transition-transform duration-500">
        <h1 class="text-3xl font-bold text-yellow-400 tracking-widest mb-6">BUTTERFLIX</h1>
        
        <?php if ($error_message): ?>
            <div class="w-full bg-red-500 bg-opacity-80 text-white p-3 rounded mb-6 text-center text-sm">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="w-full">
            <div class="mb-5">
                <input type="text" name="username" placeholder="Tên đăng nhập" required 
                       class="w-full p-4 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-500 text-white placeholder-gray-300 focus:outline-none focus:border-yellow-400 transition">
            </div>
            <div class="mb-8">
                <input type="password" name="password" placeholder="Mật khẩu" required 
                       class="w-full p-4 rounded-lg bg-gray-800 bg-opacity-50 border border-gray-500 text-white placeholder-gray-300 focus:outline-none focus:border-yellow-400 transition">
            </div>
            <button type="submit" class="w-full bg-yellow-400 text-gray-900 font-bold py-4 rounded-lg hover:bg-yellow-300 transition transform hover:scale-105 duration-200 text-lg shadow-lg">
                ĐĂNG NHẬP
            </button>
        </form>
        
        <div class="mt-8 text-gray-300 text-sm">
            Chưa có tài khoản? <a href="register.php" class="text-yellow-400 hover:underline font-bold ml-1">Đăng ký ngay</a>
        </div>
    </div>
</body>
</html>