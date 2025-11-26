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

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM series WHERE series_id = ?");
        $stmt->execute([$id]);
        echo "<script>alert('Đã xóa phim bộ thành công!'); window.location.href='manage_series.php';</script>";
    } catch (PDOException $e) {
        echo "<script>alert('Lỗi: " . $e->getMessage() . "');</script>";
    }
}

$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM series WHERE title LIKE ? ORDER BY series_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute(["%$keyword%"]);
$series_list = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Phim Bộ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-900 text-white font-sans antialiased">

<div class="flex min-h-screen">
    
    <aside class="w-64 bg-gray-800 border-r border-gray-700 flex-shrink-0 hidden md:block">
        <div class="p-6 flex items-center justify-center border-b border-gray-700">
            <h1 class="text-2xl font-bold text-yellow-400 tracking-wider">BUTTERFLIX [ADMIN]</h1>
        </div>
        <nav class="mt-6">
            <a href="index.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-tachometer-alt w-6"></i> Dashboard
            </a>
            <a href="manage_movies.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-film w-6"></i> Quản lý Phim
            </a>
            <a href="manage_series.php" class="block py-3 px-6 bg-gray-700 text-yellow-400 border-r-4 border-yellow-400 font-bold">
                <i class="fas fa-tv w-6"></i> Phim Bộ
            </a>
            <a href="manage_users.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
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
                <h2 class="text-3xl font-bold text-white">Phim Bộ (Series)</h2>
                <p class="text-gray-400 text-sm mt-1">Quản lý các bộ phim dài tập</p>
            </div>
            
            <div class="flex gap-3 w-full md:w-auto">
                <form action="" method="GET" class="relative flex items-center">
                    <input type="text" name="search" placeholder="Tìm tên phim..." value="<?php echo htmlspecialchars($keyword); ?>"
                           class="bg-gray-800 border border-gray-600 text-white text-sm rounded-lg focus:ring-yellow-400 focus:border-yellow-400 block w-64 pl-10 p-2.5">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </form>
                <a href="add_series.php" class="bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg text-sm px-5 py-2.5 flex items-center gap-2 transition shadow-lg">
                    <i class="fas fa-plus"></i> Thêm Phim Bộ
                </a>
            </div>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-400">
                    <thead class="text-xs text-gray-300 uppercase bg-gray-700 border-b border-gray-600">
                        <tr>
                            <th class="px-6 py-4">Poster</th>
                            <th class="px-6 py-4">Tên Phim</th>
                            <th class="px-6 py-4">Năm</th>
                            <th class="px-6 py-4">Quốc gia</th>
                            <th class="px-6 py-4 text-center">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($series_list) > 0): ?>
                            <?php foreach ($series_list as $series): ?>
                                <tr class="bg-gray-800 border-b border-gray-700 hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4">
                                        <img src="../<?php echo htmlspecialchars($series['poster_url']); ?>" 
                                             alt="Poster" class="w-12 h-16 object-cover rounded shadow-md border border-gray-600">
                                    </td>
                                    <td class="px-6 py-4 font-bold text-white text-base">
                                        <?php echo htmlspecialchars($series['title']); ?>
                                    </td>
                                    <td class="px-6 py-4"><?php echo htmlspecialchars($series['release_year']); ?></td>
                                    <td class="px-6 py-4"><?php echo htmlspecialchars($series['country']); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="manage_episodes.php?series_id=<?php echo $series['series_id']; ?>" 
                                               class="bg-indigo-600 hover:bg-indigo-700 text-white p-2 rounded transition" title="Quản lý Tập">
                                                <i class="fas fa-list-ol"></i>
                                            </a>
                                            <a href="edit_series.php?id=<?php echo $series['series_id']; ?>" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded transition" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="manage_series.php?delete_id=<?php echo $series['series_id']; ?>" 
                                               class="bg-red-600 hover:bg-red-700 text-white p-2 rounded transition" 
                                               onclick="return confirm('Cảnh báo: Xóa phim bộ sẽ xóa hết các tập phim! Bạn chắc chứ?');" title="Xóa">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500 italic">Không tìm thấy phim bộ nào.</td>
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