<?php
// 1. BẢO VỆ, KẾT NỐI
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../includes/db_connect.php'; // Để lấy $pdo và BASE_URL

// Kiểm tra quyền Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: " . BASE_URL . "page/home.php");
    exit;
}

// 2. LẤY ID PHIM TỪ URL
// Chúng ta cần ID để biết sửa phim nào
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    // Nếu không có ID hoặc ID không phải là số, đá về trang quản lý
    header("Location: admin/manage_movies.php?error=invalid_id");
    exit;
}
$movie_id = $_GET['id'];

// 3. KHỞI TẠO BIẾN
$error_message = '';
$success_message = '';
$movie = null; // Mảng chứa thông tin phim đang sửa
$all_genres = []; // Mảng chứa TẤT CẢ thể loại
$selected_genre_ids = []; // Mảng chứa ID các thể loại ĐÃ CHỌN

// ------------------------------------------------------------------
// 4. LOGIC R (READ - Đọc dữ liệu để điền vào form)
// ------------------------------------------------------------------
try {
    // Bước 4a: Lấy thông tin phim từ bảng 'movies'
    $stmt_movie = $pdo->prepare("SELECT * FROM movies WHERE movie_id = ?");
    $stmt_movie->execute([$movie_id]);
    $movie = $stmt_movie->fetch();

    if (!$movie) {
        // Nếu không tìm thấy phim với ID này
        header("Location: admin/manage_movies.php?error=not_found");
        exit;
    }

    // Bước 4b: Lấy TẤT CẢ thể loại (để hiển thị checkbox)
    $stmt_all_genres = $pdo->query("SELECT genre_id, name FROM genres ORDER BY name ASC");
    $all_genres = $stmt_all_genres->fetchAll();

    // Bước 4c: Lấy các thể loại ĐÃ ĐƯỢC CHỌN cho phim này
    $stmt_selected_genres = $pdo->prepare("SELECT genre_id FROM movie_genres WHERE movie_id = ?");
    $stmt_selected_genres->execute([$movie_id]);
    
    // Tạo một mảng đơn giản chỉ chứa ID, ví dụ: [1, 5, 8]
    $selected_genre_ids = $stmt_selected_genres->fetchAll(PDO::FETCH_COLUMN, 0);

} catch (PDOException $e) {
    $error_message = "Lỗi khi tải dữ liệu phim: " . $e->getMessage();
}


// ------------------------------------------------------------------
// 5. LOGIC U (UPDATE - Xử lý khi form được gửi)
// ------------------------------------------------------------------
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Lấy dữ liệu từ form
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $poster_url = trim($_POST['poster_url']);
    $trailer_url = trim($_POST['trailer_url']);
    $duration = filter_var($_POST['duration'], FILTER_SANITIZE_NUMBER_INT);
    $release_year = filter_var($_POST['release_year'], FILTER_SANITIZE_NUMBER_INT);
    $country = trim($_POST['country']);
    
    // Lấy mảng thể loại mới được chọn
    $new_selected_genres = $_POST['genres'] ?? [];

    // Validation (Kiểm tra)
    if (empty($title)) {
        $error_message = "Tên phim (title) không được để trống.";
    } elseif (empty($new_selected_genres)) {
        $error_message = "Bạn phải chọn ít nhất một thể loại cho phim.";
    } else {
        
        // -----------------------------------------------------
        // SỬ DỤNG TRANSACTION (GIAO DỊCH)
        // -----------------------------------------------------
        try {
            $pdo->beginTransaction();
            
            // Bước 1: Cập nhật (UPDATE) bảng `movies`
            $sql_update_movie = "UPDATE movies SET 
                                    title = ?, 
                                    description = ?, 
                                    poster_url = ?, 
                                    trailer_url = ?, 
                                    duration = ?, 
                                    release_year = ?, 
                                    country = ?
                                WHERE movie_id = ?";
            $stmt_update_movie = $pdo->prepare($sql_update_movie);
            $stmt_update_movie->execute([
                $title, $description, $poster_url, $trailer_url,
                ($duration ? $duration : null),
                ($release_year ? $release_year : null),
                $country,
                $movie_id // ID của phim đang sửa
            ]);

            // Bước 2: Xóa (DELETE) tất cả thể loại cũ trong `movie_genres`
            $sql_delete_genres = "DELETE FROM movie_genres WHERE movie_id = ?";
            $stmt_delete_genres = $pdo->prepare($sql_delete_genres);
            $stmt_delete_genres->execute([$movie_id]);

            // Bước 3: Thêm (INSERT) các thể loại mới vào `movie_genres`
            $sql_insert_genre = "INSERT INTO movie_genres (movie_id, genre_id) VALUES (?, ?)";
            $stmt_insert_genre = $pdo->prepare($sql_insert_genre);
            
            foreach ($new_selected_genres as $genre_id) {
                $stmt_insert_genre->execute([$movie_id, $genre_id]);
            }
            
            // Bước 4: Xác nhận (Commit) Transaction
            $pdo->commit();
            
            $success_message = "Đã cập nhật phim '$title' thành công!";
            
            // Tải lại dữ liệu mới sau khi cập nhật để form hiển thị đúng
            $stmt_movie->execute([$movie_id]);
            $movie = $stmt_movie->fetch();
            $stmt_selected_genres->execute([$movie_id]);
            $selected_genre_ids = $stmt_selected_genres->fetchAll(PDO::FETCH_COLUMN, 0);

        } catch (Exception $e) {
            // Bước 5: Hủy bỏ (Rollback) Transaction nếu có lỗi
            $pdo->rollBack();
            $error_message = "Lỗi nghiêm trọng khi cập nhật phim: " . $e->getMessage();
        }
    }
}

// 6. HIỂN THỊ HEADER
include '../includes/admin_header.php';
?>

<h1 class="text-3xl font-bold text-yellow-400 mb-8">
    Chỉnh Sửa Phim Lẻ: 
    <span class="text-white"><?php echo htmlspecialchars($movie['title']); ?></span>
</h1>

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
    
    <form action="admin/edit_movie.php?id=<?php echo $movie_id; ?>" method="POST">
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <div class="md:col-span-2 space-y-6">
                <div>
                    <label for="title" class="block text-gray-300 mb-2 font-semibold">Tên Phim (Title)</label>
                    <input type="text" id="title" name="title" 
                           value="<?php echo htmlspecialchars($movie['title']); ?>"
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400" required>
                </div>
                
                <div>
                    <label for="description" class="block text-gray-300 mb-2 font-semibold">Mô Tả (Description)</label>
                    <textarea id="description" name="description" rows="10" 
                              class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400"><?php echo htmlspecialchars($movie['description']); ?></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="duration" class="block text-gray-300 mb-2 font-semibold">Thời lượng (phút)</label>
                        <input type="number" id="duration" name="duration" 
                               value="<?php echo htmlspecialchars($movie['duration']); ?>"
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                    <div>
                        <label for="release_year" class="block text-gray-300 mb-2 font-semibold">Năm phát hành</label>
                        <input type="number" id="release_year" name="release_year" min="1900" max="2099" 
                               value="<?php echo htmlspecialchars($movie['release_year']); ?>"
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                    <div>
                        <label for="country" class="block text-gray-300 mb-2 font-semibold">Quốc gia</label>
                        <input type="text" id="country" name="country" 
                               value="<?php echo htmlspecialchars($movie['country']); ?>"
                               class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                    </div>
                </div>

                <div>
                    <label for="poster_url" class="block text-gray-300 mb-2 font-semibold">Link ảnh Poster (Poster URL)</label>
                    <div class="flex gap-4 items-start">
                        <!-- Ô Nhập liệu -->
                        <div class="flex-1">
                            <input type="text" id="poster_url" name="poster_url" 
                                   value="<?php echo htmlspecialchars($movie['poster_url']); ?>"
                                   class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                            <p class="text-xs text-gray-500 mt-1"></p>
                        </div>
                        <!-- Ảnh Xem trước -->
                        <div class="w-24 flex-shrink-0">
                            <img src="../<?php echo htmlspecialchars($movie['poster_url']); ?>" 
                                 alt="Preview" 
                                 class="w-full h-36 object-cover rounded border border-gray-600 shadow-md">
                            <p class="text-xs text-center text-gray-400 mt-1"></p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label for="trailer_url" class="block text-gray-300 mb-2 font-semibold">Link Trailer (Trailer URL)</label>
                    <input type="text" id="trailer_url" name="trailer_url" 
                           value="<?php echo htmlspecialchars($movie['trailer_url']); ?>"
                           class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg focus:outline-none focus:border-yellow-400">
                </div>
            </div>
            
            <div class="md:col-span-1">
                <label class="block text-gray-300 mb-3 font-semibold">Thể loại (Chọn ít nhất 1)</label>
                <div class="bg-gray-700 p-4 rounded-lg max-h-96 overflow-y-auto border border-gray-600">
                    <div class="space-y-2">
                        <?php foreach ($all_genres as $genre): ?>
                            <?php
                                // KIỂM TRA XEM CHECKBOX NÀY CÓ NÊN ĐƯỢC CHỌN SẴN KHÔNG?
                                // Dùng hàm in_array() để kiểm tra $genre['genre_id']
                                // có nằm trong mảng $selected_genre_ids không.
                                $is_checked = in_array($genre['genre_id'], $selected_genre_ids);
                            ?>
                            <label class="flex items-center text-white p-2 rounded hover:bg-gray-600">
                                <input type="checkbox" name="genres[]" value="<?php echo $genre['genre_id']; ?>" 
                                       class="w-5 h-5 bg-gray-800 border-gray-500 rounded text-yellow-500 focus:ring-yellow-500"
                                       <?php echo $is_checked ? 'checked' : ''; ?> >
                                <span class="ml-3"><?php echo htmlspecialchars($genre['name']); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            
        </div>
        
        <div class="mt-8 pt-6 border-t border-gray-700">
            <button type="submit" class="w-full md:w-auto bg-yellow-400 text-gray-900 font-bold px-8 py-3 rounded-lg hover:bg-yellow-300 transition text-lg">
                Cập Nhật Phim
            </button>
        </div>
        
    </form>
</div>

<?php
// 8. HIỂN THỊ FOOTER
include '../includes/admin_footer.php';
?>