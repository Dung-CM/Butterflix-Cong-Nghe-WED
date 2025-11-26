<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

$error = '';
$user = ['user_id' => '', 'username' => '', 'email' => '', 'role' => 'user'];
$is_edit = false;

// Kiểm tra Mode (Thêm hay Sửa)
if (isset($_GET['id'])) {
    $is_edit = true;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$_GET['id']]);
    $user = $stmt->fetch();
    if (!$user) die("Không tìm thấy user.");
}

// Xử lý POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];
    
    if (empty($username) || empty($email)) {
        $error = "Vui lòng nhập đủ thông tin.";
    } else {
        try {
            if ($is_edit) {
                // EDIT
                if (!empty($password)) {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    $sql = "UPDATE users SET username=?, email=?, password_hash=?, role=? WHERE user_id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$username, $email, $hashed, $role, $user['user_id']]);
                } else {
                    $sql = "UPDATE users SET username=?, email=?, role=? WHERE user_id=?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$username, $email, $role, $user['user_id']]);
                }
                header("Location: manage_users.php"); exit;
            } else {
                // ADD
                if (empty($password)) {
                    $error = "Cần nhập mật khẩu cho user mới.";
                } else {
                    $hashed = password_hash($password, PASSWORD_DEFAULT);
                    // Lưu ý cột mật khẩu trong DB bạn là 'password' hay 'password_hash'? (Ở đây tôi để 'password' theo chuẩn file SQL)
                    $sql = "INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$username, $email, $hashed, $role]);
                    header("Location: manage_users.php"); exit;
                }
            }
        } catch (PDOException $e) {
            $error = "Lỗi: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?php echo $is_edit ? 'Sửa User' : 'Thêm User'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white font-sans flex items-center justify-center min-h-screen">

    <div class="bg-gray-800 rounded-lg shadow-2xl border border-gray-700 w-full max-w-lg p-8">
        
        <div class="flex justify-between items-center mb-6 border-b border-gray-700 pb-4">
            <h2 class="text-2xl font-bold text-yellow-400">
                <?php if($is_edit): ?>
                    <i class="fas fa-edit mr-2"></i> Chỉnh sửa User
                <?php else: ?>
                    <i class="fas fa-user-plus mr-2"></i> Thêm User Mới
                <?php endif; ?>
            </h2>
            <a href="manage_users.php" class="text-gray-400 hover:text-white transition">
                <i class="fas fa-times text-xl"></i>
            </a>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-900/50 border border-red-700 text-red-300 p-3 rounded mb-6 text-sm flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-5">
                <label class="block text-gray-300 text-sm font-bold mb-2">Tên đăng nhập</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg p-3 focus:ring-yellow-400 focus:border-yellow-400 placeholder-gray-500">
            </div>

            <div class="mb-5">
                <label class="block text-gray-300 text-sm font-bold mb-2">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg p-3 focus:ring-yellow-400 focus:border-yellow-400 placeholder-gray-500">
            </div>

            <div class="mb-5">
                <label class="block text-gray-300 text-sm font-bold mb-2">
                    Mật khẩu <?php echo $is_edit ? '<span class="text-xs font-normal text-gray-500">(Để trống nếu không đổi)</span>' : ''; ?>
                </label>
                <input type="password" name="password" placeholder="********"
                       class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg p-3 focus:ring-yellow-400 focus:border-yellow-400 placeholder-gray-500">
            </div>

            <div class="mb-8">
                <label class="block text-gray-300 text-sm font-bold mb-2">Vai trò (Role)</label>
                <div class="relative">
                    <select name="role" class="w-full bg-gray-700 border border-gray-600 text-white rounded-lg p-3 focus:ring-yellow-400 focus:border-yellow-400 appearance-none">
                        <option value="user" <?php echo ($user['role'] == 'user') ? 'selected' : ''; ?>>User (Người dùng thường)</option>
                        <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin (Quản trị viên)</option>
                    </select>
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-2 text-gray-400">
                        <i class="fas fa-chevron-down text-xs"></i>
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-3 rounded-lg shadow-lg transition transform hover:scale-[1.02] duration-200">
                <i class="fas fa-save mr-2"></i> Lưu Thông Tin
            </button>
        </form>
    </div>

</body>
</html>