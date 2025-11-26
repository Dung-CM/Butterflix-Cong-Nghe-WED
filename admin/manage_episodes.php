<?php
// 1. BẢO VỆ, KẾT NỐI
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../includes/db_connect.php'; // Để lấy $pdo và BASE_URL

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ".BASE_URL."page/home.php");
    exit;
}

// ------------------------------------------------------------------
// 2. LẤY ID PHIM BỘ (QUAN TRỌNG NHẤT)
// ------------------------------------------------------------------
if (!isset($_GET['series_id']) || !is_numeric($_GET['series_id'])) {
    header("Location: admin/manage_series.php?error=no_series_id");
    exit;
}
$series_id = $_GET['series_id'];

// 3. LẤY THÔNG TIN PHIM BỘ ĐỂ HIỂN THỊ
try {
    $stmt_series = $pdo->prepare("SELECT title FROM series WHERE series_id = ?");
    $stmt_series->execute([$series_id]);
    $series = $stmt_series->fetch();
    if (!$series) {
        header("Location: admin/manage_series.php?error=not_found");
        exit;
    }
    $series_title = $series['title'];
} catch (PDOException $e) {
    die("Lỗi: " . $e->getMessage());
}

// 4. KHỞI TẠO BIẾN
$error_message = '';
$success_message = '';
$edit_mode = false;
$episode_to_edit = null;

// ------------------------------------------------------------------
// 5. XỬ LÝ LOGIC (CREATE, UPDATE, DELETE)
// ------------------------------------------------------------------

// LOGIC C (CREATE - Thêm tập mới)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_episode'])) {
    $episode_number = trim($_POST['episode_number']);
    $title = trim($_POST['title']);
    $video_url = trim($_POST['video_url']);
    
    if (empty($episode_number) || empty($video_url)) {
        $error_message = "Số tập và Link Video không được để trống.";
    } else {
        try {
            // Dựa trên bảng 'episodes'
            $sql = "INSERT INTO episodes (series_id, episode_number, title, video_url) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$series_id, $episode_number, $title, $video_url]);
            $success_message = "Đã thêm Tập $episode_number thành công!";
        } catch (PDOException $e) {
            $error_message = "Lỗi: " . $e->getMessage();
        }
    }
}

// LOGIC U (UPDATE - Cập nhật tập)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_episode'])) {
    $episode_id = $_POST['episode_id'];
    $episode_number = trim($_POST['episode_number']);
    $title = trim($_POST['title']);
    $video_url = trim($_POST['video_url']);
    
    if (empty($episode_number) || empty($video_url)) {
        $error_message = "Số tập và Link Video không được để trống.";
    } else {
        try {
            $sql = "UPDATE episodes SET episode_number = ?, title = ?, video_url = ? 
                    WHERE episode_id = ? AND series_id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$episode_number, $title, $video_url, $episode_id, $series_id]);
            $success_message = "Đã cập nhật Tập $episode_number thành công!";
        } catch (PDOException $e) {
            $error_message = "Lỗi: " . $e->getMessage();
        }
    }
}

// LOGIC D (DELETE - Xóa tập)
if (isset($_GET['delete_id'])) {
    $episode_id = $_GET['delete_id'];
    try {
        $sql = "DELETE FROM episodes WHERE episode_id = ? AND series_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$episode_id, $series_id]);
        $success_message = "Đã xóa tập phim thành công!";
        
        // Chuyển hướng để xóa 'delete_id' khỏi URL
        header("Location: admin/manage_episodes.php?series_id=$series_id&delete_success=1");
        exit;
    } catch (PDOException $e) {
        $error_message = "Lỗi: " . $e->getMessage();
    }
}

// LOGIC R (READ - Lấy 1 tập để SỬA)
if (isset($_GET['edit_id'])) {
    $edit_mode = true;
    $episode_id = $_GET['edit_id'];
    
    $sql = "SELECT * FROM episodes WHERE episode_id = ? AND series_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$episode_id, $series_id]);
    $episode_to_edit = $stmt->fetch();
    
    if (!$episode_to_edit) {
        $error_message = "Không tìm thấy tập phim này.";
        $edit_mode = false;
    }
}

// ------------------------------------------------------------------
// 6. LOGIC R (READ - Lấy tất cả tập để hiển thị)
// ------------------------------------------------------------------
$episodes_list = [];
try {
    $stmt_list = $pdo->prepare("SELECT * FROM episodes WHERE series_id = ? ORDER BY episode_number ASC");
    $stmt_list->execute([$series_id]);
    $episodes_list = $stmt_list->fetchAll();
} catch (PDOException $e) {
    $error_message = "Không thể tải danh sách tập: " . $e->getMessage();
}

// 7. HIỂN THỊ HEADER
include '../includes/admin_header.php';
?>

<h1 class="text-3xl font-bold text-yellow-400 mb-2">
    Quản Lý Tập Phim
</h1>
<h2 class="text-xl text-gray-300 mb-6">
    Cho Phim Bộ: <span class="font-bold text-white"><?php echo htmlspecialchars($series_title); ?></span>
</h2>

<div class="mb-6">
    <a href="admin/manage_series.php" class="text-gray-400 hover:text-yellow-400 transition">
        &larr; Quay lại Danh sách Phim Bộ
    </a>
</div>

<?php if ($error_message): ?>
    <div class="bg-red-500 text-white p-4 rounded-lg mb-6">
        <?php echo $error_message; ?>
    </div>
<?php endif; ?>
<?php if ($success_message): ?>
    <div class="bg-green-500 text-white p-4 rounded-lg mb-6">
        <?php echo $success_message; ?>
    </div>
<?php endif; ?>

<div class="bg-gray-800 p-6 rounded-lg shadow-lg mb-10">
    <h2 class="text-2xl font-bold text-yellow-400 mb-6">
        <?php echo $edit_mode ? 'Chỉnh Sửa Tập Phim' : 'Thêm Tập Phim Mới'; ?>
    </h2>
    
    <form action="admin/manage_episodes.php?series_id=<?php echo $series_id; ?>" method="POST">
    
        <?php if ($edit_mode): ?>
            <input type="hidden" name="episode_id" value="<?php echo htmlspecialchars($episode_to_edit['episode_id']); ?>">
        <?php endif; ?>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <div class="md:col-span-1">
                <label for="episode_number" class="block text-gray-300 mb-2">Số Tập</label>
                <input type="number" id="episode_number" name="episode_number" min="1"
                       value="<?php echo $edit_mode ? htmlspecialchars($episode_to_edit['episode_number']) : ''; ?>"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400" required>
            </div>
            
            <div class="md:col-span-1">
                <label for="title" class="block text-gray-300 mb-2">Tên Tập (Tùy chọn)</label>
                <input type="text" id="title" name="title"
                       value="<?php echo $edit_mode ? htmlspecialchars($episode_to_edit['title']) : ''; ?>"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
            </div>

            <div class="md:col-span-2">
                <label for="video_url" class="block text-gray-300 mb-2">Link Video (Embed hoặc .mp4)</label>
                <input type="text" id="video_url" name="video_url"
                       value="<?php echo $edit_mode ? htmlspecialchars($episode_to_edit['video_url']) : ''; ?>"
                       placeholder="https://example.com/player.html?id=... hoặc /drive/video.mp4"
                       class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400" required>
            </div>
        </div>
        
        <div class="flex items-center justify-end mt-6">
            <?php if ($edit_mode): ?>
                <button type="submit" name="update_episode" class="bg-yellow-400 text-gray-900 font-bold px-6 py-2 rounded-lg hover:bg-yellow-300 transition">
                    Cập Nhật Tập
                </button>
                <a href="admin/manage_episodes.php?series_id=<?php echo $series_id; ?>" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-500 transition ml-4">
                    Hủy Sửa
                </a>
            <?php else: ?>
                <button type="submit" name="add_episode" class="bg-green-500 text-white font-bold px-6 py-2 rounded-lg hover:bg-green-400 transition">
                    Thêm Tập
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>


<div class="bg-gray-800 p-6 rounded-lg shadow-lg">
    <h2 class="text-2xl font-bold text-yellow-400 mb-6">
        Danh Sách Tập Phim (Sắp xếp theo Số tập)
    </h2>
    <table class="w-full">
        <thead>
            <tr class="border-b border-gray-700">
                <th class="text-left text-gray-300 p-3">Số Tập</th>
                <th class="text-left text-gray-300 p-3">Tên Tập</th>
                <th class="text-left text-gray-300 p-3">Link Video (Rút gọn)</th>
                <th class="text-left text-gray-300 p-3">Thao Tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($episodes_list)): ?>
                <tr>
                    <td colspan="4" class="text-center text-gray-500 p-6">Chưa có tập phim nào.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($episodes_list as $episode): ?>
                    <tr class="border-b border-gray-700 hover:bg-gray-700">
                        <td class="p-3 font-bold">Tập <?php echo htmlspecialchars($episode['episode_number']); ?></td>
                        <td class="p-3 font-semibold"><?php echo htmlspecialchars($episode['title']); ?></td>
                        <td class="p-3 text-gray-400 text-sm italic" title="<?php echo htmlspecialchars($episode['video_url']); ?>">
                            <?php echo htmlspecialchars(substr($episode['video_url'], 0, 50)); ?>...
                        </td>
                        <td class="p-3 whitespace-nowrap">
                            <a href="admin/manage_episodes.php?series_id=<?php echo $series_id; ?>&edit_id=<?php echo $episode['episode_id']; ?>" 
                               class="text-yellow-400 hover:text-yellow-300 font-semibold mr-4">
                               Sửa
                            </a>
                            <a href="admin/manage_episodes.php?series_id=<?php echo $series_id; ?>&delete_id=<?php echo $episode['episode_id']; ?>" 
                               class="text-red-400 hover:text-red-300 font-semibold"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa tập phim này?');">
                               Xóa
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
// 9. HIỂN THỊ FOOTER
include '../includes/admin_footer.php';
?>