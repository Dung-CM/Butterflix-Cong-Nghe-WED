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

$edit_mode = false;
$genre_to_edit = null;
$msg = '';

// XỬ LÝ POST (Thêm/Sửa)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    
    if (isset($_POST['add_genre']) && !empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO genres (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $desc]);
        echo "<script>alert('Thêm thể loại thành công!'); window.location.href='manage_genres.php';</script>";
    }
    elseif (isset($_POST['update_genre']) && !empty($name)) {
        $id = $_POST['genre_id'];
        $stmt = $pdo->prepare("UPDATE genres SET name=?, description=? WHERE genre_id=?");
        $stmt->execute([$name, $desc, $id]);
        echo "<script>alert('Cập nhật thành công!'); window.location.href='manage_genres.php';</script>";
    }
}

// XỬ LÝ GET (Xóa/Chế độ Sửa)
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM genres WHERE genre_id = ?");
    $stmt->execute([$_GET['delete_id']]);
    echo "<script>window.location.href='manage_genres.php';</script>";
}
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $stmt = $pdo->prepare("SELECT * FROM genres WHERE genre_id = ?");
    $stmt->execute([$_GET['edit_id']]);
    $genre_to_edit = $stmt->fetch();
}

$genres = $pdo->query("SELECT * FROM genres ORDER BY genre_id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Thể loại</title>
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
            <a href="manage_series.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-tv w-6"></i> Phim Bộ
            </a>
            <a href="manage_users.php" class="block py-3 px-6 text-gray-400 hover:bg-gray-700 hover:text-white transition">
                <i class="fas fa-users w-6"></i> Quản lý User
            </a>
            <a href="manage_genres.php" class="block py-3 px-6 bg-gray-700 text-yellow-400 border-r-4 border-yellow-400 font-bold">
                <i class="fas fa-tags w-6"></i> Thể loại
            </a>
            <a href="../logout.php" class="block py-3 px-6 text-red-400 hover:bg-red-900/20 hover:text-red-300 mt-10 transition">
                <i class="fas fa-sign-out-alt w-6"></i> Đăng Xuất
            </a>
        </nav>
    </aside>

    <main class="flex-1 p-8 overflow-y-auto">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-white">Quản lý Thể Loại</h2>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="bg-gray-800 rounded-lg shadow-xl p-6 border border-gray-700 sticky top-4">
                    <h3 class="text-xl font-bold text-yellow-400 mb-4 border-b border-gray-700 pb-2">
                        <?php echo $edit_mode ? 'Cập nhật Thể loại' : 'Thêm Thể loại Mới'; ?>
                    </h3>
                    
                    <form method="POST">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="genre_id" value="<?php echo $genre_to_edit['genre_id']; ?>">
                        <?php endif; ?>

                        <div class="mb-4">
                            <label class="block text-gray-400 text-sm font-bold mb-2">Tên Thể loại</label>
                            <input type="text" name="name" required
                                   value="<?php echo $edit_mode ? htmlspecialchars($genre_to_edit['name']) : ''; ?>"
                                   class="w-full bg-gray-700 border border-gray-600 text-white rounded p-2.5 focus:ring-yellow-400 focus:border-yellow-400">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-400 text-sm font-bold mb-2">Mô tả</label>
                            <textarea name="description" rows="3"
                                      class="w-full bg-gray-700 border border-gray-600 text-white rounded p-2.5 focus:ring-yellow-400 focus:border-yellow-400"><?php echo $edit_mode ? htmlspecialchars($genre_to_edit['description']) : ''; ?></textarea>
                        </div>

                        <div class="flex gap-2">
                            <?php if ($edit_mode): ?>
                                <button type="submit" name="update_genre" class="flex-1 bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-4 rounded transition">
                                    Cập nhật
                                </button>
                                <a href="manage_genres.php" class="flex-1 bg-gray-600 hover:bg-gray-500 text-white text-center font-bold py-2 px-4 rounded transition">
                                    Hủy
                                </a>
                            <?php else: ?>
                                <button type="submit" name="add_genre" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition shadow-lg">
                                    <i class="fas fa-plus mr-1"></i> Thêm Mới
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700">
                    <table class="w-full text-sm text-left text-gray-400">
                        <thead class="text-xs text-gray-300 uppercase bg-gray-700 border-b border-gray-600">
                            <tr>
                                <th class="px-6 py-4 w-16">ID</th>
                                <th class="px-6 py-4">Tên Thể loại</th>
                                <th class="px-6 py-4">Mô tả</th>
                                <th class="px-6 py-4 text-center w-32">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($genres as $genre): ?>
                                <tr class="border-b border-gray-700 hover:bg-gray-700/50 transition">
                                    <td class="px-6 py-4">#<?php echo $genre['genre_id']; ?></td>
                                    <td class="px-6 py-4 font-bold text-white"><?php echo htmlspecialchars($genre['name']); ?></td>
                                    <td class="px-6 py-4 text-xs italic"><?php echo htmlspecialchars($genre['description']); ?></td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="manage_genres.php?edit_id=<?php echo $genre['genre_id']; ?>" 
                                               class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded transition" title="Sửa">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="manage_genres.php?delete_id=<?php echo $genre['genre_id']; ?>" 
                                               class="bg-red-600 hover:bg-red-700 text-white p-2 rounded transition" 
                                               onclick="return confirm('Xóa thể loại này?');" title="Xóa">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>
    </main>
</div>
</body>
</html>