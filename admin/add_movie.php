<?php
// 1. BẢO VỆ, KẾT NỐI, VÀ LẤY THỂ LOẠI
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../includes/db_connect.php'; // Để lấy $pdo và BASE_URL

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL . "page/home.php");
    exit;
}

// KHỞI TẠO BIẾN
$error_message = '';
$success_message = '';
$all_genres = []; // Mảng để chứa tất cả thể loại

// LẤY TẤT CẢ THỂ LOẠI (cho checkbox)
try {
    $stmt_genres = $pdo->query("SELECT genre_id, name FROM genres ORDER BY name ASC");
    $all_genres = $stmt_genres->fetchAll();
} catch (PDOException $e) {
    $error_message = "Không thể tải danh sách thể loại: " . $e->getMessage();
}

// ------------------------------------------------------------------
// 2. LOGIC C (CREATE - Thêm mới)
// ------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu từ form (dựa trên bảng 'movies')
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $poster_url = trim($_POST['poster_url']);
    $trailer_url = trim($_POST['trailer_url']);
    $duration = filter_var($_POST['duration'], FILTER_SANITIZE_NUMBER_INT);
    $release_year = filter_var($_POST['release_year'], FILTER_SANITIZE_NUMBER_INT);
    $country = trim($_POST['country']);
    
    // Lấy mảng các thể loại được chọn
    // (ví dụ: [1, 3, 5])
    $selected_genres = $_POST['genres'] ?? []; // '?? []' để tránh lỗi nếu không chọn gì

    // Validation (Kiểm tra)
    if (empty($title)) {
        $error_message = "Tên phim (title) không được để trống.";
    } elseif (empty($selected_genres)) {
        $error_message = "Bạn phải chọn ít nhất một thể loại cho phim.";
    } else {
        
        // -----------------------------------------------------
        // SỬ DỤNG TRANSACTION (GIAO DỊCH)
        // Vì chúng ta ghi vào 2 bảng (movies và movie_genres)
        // Nếu 1 trong 2 lỗi -> Hủy cả 2
        // -----------------------------------------------------
        
        try {
            // Bắt đầu Transaction
            $pdo->beginTransaction();
            
            // Bước 1: Thêm vào bảng `movies`
            $sql_movie = "INSERT INTO movies (title, description, poster_url, trailer_url, duration, release_year, country) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt_movie = $pdo->prepare($sql_movie);
            $stmt_movie->execute([
                $title, 
                $description, 
                $poster_url, 
                $trailer_url, 
                ($duration ? $duration : null), // Gửi NULL nếu rỗng
                ($release_year ? $release_year : null), 
                $country
            ]);
            
            // Bước 2: Lấy ID của phim vừa mới thêm
            $new_movie_id = $pdo->lastInsertId();
            
            // Bước 3: Thêm vào bảng `movie_genres` (bảng nối)
            // Dùng vòng lặp cho các thể loại đã chọn
            $sql_genre = "INSERT INTO movie_genres (movie_id, genre_id) VALUES (?, ?)";
            $stmt_genre = $pdo->prepare($sql_genre);
            
            foreach ($selected_genres as $genre_id) {
                $stmt_genre->execute([$new_movie_id, $genre_id]);
            }
            
            // Bước 4: Nếu mọi thứ OK, xác nhận (Commit) Transaction
            $pdo->commit();
            
            $success_message = "Đã thêm phim '$title' thành công!";
            // Tùy chọn: Chuyển hướng về trang quản lý
            // header("Location: admin/manage_movies.php?success=1");
            
        } catch (Exception $e) {
            // Bước 5: Nếu có lỗi, hủy bỏ (Rollback) Transaction
            $pdo->rollBack();
            $error_message = "Lỗi nghiêm trọng khi thêm phim: " . $e->getMessage();
        }
    }
}

// 3. HIỂN THỊ HEADER
include '../includes/admin_header.php';
?>

<h1 class="text-3xl font-bold text-yellow-400 mb-8">Thêm Phim Lẻ Mới</h1>

<div class="mb-6">
    <a href="admin/manage_movies.php" class="text-gray-400 hover:text-yellow-400 transition">
        &larr; Quay lại Danh sách Phim Lẻ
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

<div class="bg-gray-800 p-8 rounded-lg shadow-lg">
    <form action="admin/add_movie.php" method="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-2 space-y-6">
                <div>
                    <label for="title" class="block text-gray-300 mb-2 font-semibold">Tên Phim (Title)</label>
                    <input type="text" id="title" name="title" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400" required>
                </div>
                
                <div>
                    <label for="description" class="block text-gray-300 mb-2 font-semibold">Mô Tả (Description)</label>
                    <textarea id="description" name="description" rows="10" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="duration" class="block text-gray-300 mb-2 font-semibold">Thời lượng (phút)</label>
                        <input type="number" id="duration" name="duration" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                    <div>
                        <label for="release_year" class="block text-gray-300 mb-2 font-semibold">Năm phát hành</label>
                        <input type="number" id="release_year" name="release_year" min="1900" max="2099" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                    <div>
                        <label for="country" class="block text-gray-300 mb-2 font-semibold">Quốc gia</label>
                        <input type="text" id="country" name="country" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                </div>

                <div>
                    <label for="poster_url" class="block text-gray-300 mb-2 font-semibold">Link ảnh Poster (Poster URL)</label>
                    <input type="text" id="poster_url" name="poster_url" placeholder="https://example.com/image.jpg" class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                </div>
                
                <div>
                    <label for="trailer_url" class="block text-gray-300 mb-2 font-semibold">Link Trailer (Trailer URL)</label>
                    <input type="text" id="trailer_url" name="trailer_url" placeholder="https://youtube.com/watch?v=..." class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                </div>
            </div>
            
            <div class="md:col-span-1">
                <label class="block text-gray-300 mb-3 font-semibold">Thể loại (Chọn ít nhất 1)</label>
                <div class="bg-gray-700 p-4 rounded-lg max-h-96 overflow-y-auto border border-gray-600">
                    <div class="space-y-2">
                        <?php if (empty($all_genres)): ?>
                            <p class="text-red-400">Lỗi: Không tìm thấy thể loại. Hãy thêm thể loại trước.</p>
                        <?php else: ?>
                            <?php foreach ($all_genres as $genre): ?>
                                <label class="flex items-center text-white p-2 rounded hover:bg-gray-600">
                                    <input type="checkbox" name="genres[]" value="<?php echo $genre['genre_id']; ?>" 
                                           class="w-5 h-5 bg-gray-800 border-gray-500 rounded text-yellow-500 focus:ring-yellow-500">
                                    <span class="ml-3"><?php echo htmlspecialchars($genre['name']); ?></span>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-700">
            <button type="submit" class="w-full md:w-auto bg-green-500 text-white font-bold px-8 py-3 rounded-lg hover:bg-green-400 transition text-lg">
                + Thêm Phim Mới
            </button>
        </div>
        
    </form>
</div>

<?php
// 5. HIỂN THỊ FOOTER
include '../includes/admin_footer.php';
?>