<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// Check quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Xử lý Xóa
if (isset($_POST['delete_id'])) {
    $id = $_POST['delete_id'];
    if ($id == $_SESSION['user_id']) {
        echo "<script>alert('Không thể xóa chính mình!');</script>";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$id]);
        echo "<script>window.location.href='manage_users.php';</script>";
    }
}

// Tìm kiếm & Lấy danh sách
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY user_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$keyword%", "%$keyword%"]);
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Người dùng</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

<div class="flex min-h-screen">
    
    <aside class="w-64 bg-gray-800 border-r border-gray-700 flex-shrink-0 hidden md:block">
        <div class="p-6 flex items-center justify-center border-b border-gray-700">
            <h1 class="text-2xl font-bold text-yellow-400 tracking-wider"> BUTTERFLIX [ADMIN]</h1>
        </div>
        <nav class="mt-6">
            <a href="index.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-tachometer-alt w-6"></i> Dashboard
            </a>
            <a href="manage_movies.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-film w-6"></i> Quản lý Phim
            </a>
            <a href="manage_series.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-tv w-6"></i> Phim Bộ
            </a>
            <a href="manage_users.php" class="block py-3 px-6 bg-gray-700 text-yellow-400 border-r-4 border-yellow-400 font-bold">
                <i class="fas fa-users w-6"></i> Quản lý User
            </a>
            <a href="manage_genres.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-tags w-6"></i> Thể loại
            </a>
            
            <a href="../logout.php" class="block py-3 px-6 text-red-400 hover:bg-red-900/20 hover:text-red-300 mt-10 transition">
                <i class="fas fa-sign-out-alt w-6"></i> Đăng Xuất
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-bold text-white">Quản Lý Người Dùng</h2>
                <p class="text-gray-400 text-sm mt-1">Danh sách tất cả tài khoản hệ thống</p>
            </div>
            
            <div class="flex gap-3 w-full md:w-auto">
                <form action="" method="GET" class="relative flex items-center">
                    <input type="text" name="search" placeholder="Tìm tên, email..." value="<?php echo htmlspecialchars($keyword); ?>"
                           class="bg-gray-800 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-64 pl-10 p-2.5">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </form>

                <a href="user_form.php" class="bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg text-sm px-5 py-2.5 flex items-center gap-2 transition shadow-lg">
                    <i class="fas fa-plus"></i> Thêm User
                </a>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-300 uppercase bg-gray-700 border-b border-gray-600">
                        <tr>
                            <th scope="col" class="px-6 py-4">ID</th>
                            <th scope="col" class="px-6 py-4">Thành viên</th>
                            <th scope="col" class="px-6 py-4">Email</th>
                            <th scope="col" class="px-6 py-4">Vai trò</th>
                            <th scope="col" class="px-6 py-4 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($users) > 0): ?>
                            <?php foreach ($users as $user): ?>
                                <tr class="bg-gray-800 border-b border-gray-700 hover:bg-gray-700/50 transition duration-150">
                                    <td class="px-6 py-4 font-medium text-gray-400">#<?php echo $user['user_id']; ?></td>
                                    
                                    <td class="px-6 py-4 flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-yellow-400 to-orange-500 flex items-center justify-center text-gray-900 font-bold text-lg shadow">
                                            <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                                        </div>
                                        <span class="font-bold text-white text-base"><?php echo htmlspecialchars($user['username']); ?></span>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-gray-300"><?php echo htmlspecialchars($user['email']); ?></td>
                                    
                                    <td class="px-6 py-4">
                                        <?php if ($user['role'] == 'admin'): ?>
                                            <span class="bg-red-900/50 text-red-300 text-xs font-bold px-3 py-1 rounded-full border border-red-800">
                                                ADMIN
                                            </span>
                                        <?php else: ?>
                                            <span class="bg-blue-900/50 text-blue-300 text-xs font-bold px-3 py-1 rounded-full border border-blue-800">
                                                USER
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="user_form.php?id=<?php echo $user['user_id']; ?>" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded transition" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            
                                            <?php if ($user['user_id'] != $_SESSION['user_id']): ?>
                                                <form method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');" class="inline">
                                                    <input type="hidden" name="delete_id" value="<?php echo $user['user_id']; ?>">
                                                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white p-2 rounded transition" title="Xóa">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">
                                    Không tìm thấy dữ liệu phù hợp.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </main>
</div>

</body>
</html>