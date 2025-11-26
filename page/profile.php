<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// 1. CHẶN KHÁCH
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// 2. XỬ LÝ FORM (POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // --- A. XỬ LÝ UPLOAD AVATAR (Khi bấm nút Lưu) ---
    if (isset($_POST['update_avatar'])) {
        if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === 0) {
            $file = $_FILES['avatar_file'];
            $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            
            if (in_array($file_ext, $allowed)) {
                if ($file['size'] < 5000000) { // 5MB
                    $new_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
                    $upload_dir = '../assets/images/avatars/';
                    // Tạo thư mục nếu chưa có
                    if (!file_exists($upload_dir)) { mkdir($upload_dir, 0777, true); }
                    
                    $destination = $upload_dir . $new_name;
                    // Đường dẫn lưu DB (tương đối từ root)
                    $db_path = 'assets/images/avatars/' . $new_name;

                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        $stmt = $pdo->prepare("UPDATE users SET avatar_url = ? WHERE user_id = ?");
                        if ($stmt->execute([$db_path, $user_id])) {
                            // Cập nhật lại session để header hiển thị ảnh mới ngay
                            $_SESSION['avatar_url'] = $db_path;
                            $message = "Đã cập nhật ảnh đại diện mới!";
                        } else { $error = "Lỗi CSDL."; }
                    } else { $error = "Không thể lưu file ảnh."; }
                } else { $error = "Ảnh quá lớn (Tối đa 5MB)."; }
            } else { $error = "Chỉ chấp nhận file ảnh (JPG, PNG, GIF)."; }
        } else {
            // Người dùng bấm lưu nhưng chưa chọn file
             $error = "Vui lòng chọn ảnh trước khi lưu.";
        }
    }

    // --- B. XỬ LÝ ĐỔI MẬT KHẨU ---
    if (isset($_POST['change_password'])) {
        $new_pass = $_POST['new_password'];
        $confirm_pass = $_POST['confirm_password'];

        if ($new_pass === $confirm_pass) {
            if (strlen($new_pass) >= 3) {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                // LƯU Ý: Kiểm tra lại tên cột mật khẩu trong CSDL của bạn là 'password' hay 'password_hash'
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE user_id = ?"); 
                if ($stmt->execute([$new_hash, $user_id])) {
                    $message = "Đổi mật khẩu thành công!";
                }
            } else { $error = "Mật khẩu quá ngắn (tối thiểu 3 ký tự)."; }
        } else { $error = "Mật khẩu xác nhận không khớp."; }
    }
}

// 3. LẤY THÔNG TIN USER & XỬ LÝ HIỂN THỊ ẢNH
$stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// --- LOGIC XỬ LÝ ĐƯỜNG DẪN ẢNH (SỬA LỖI) ---
// 1. Ưu tiên lấy từ Session nếu vừa cập nhật để khớp với Header, nếu không thì lấy từ DB
$current_avatar = isset($_SESSION['avatar_url']) ? $_SESSION['avatar_url'] : $user['avatar_url'];

// 2. Nếu rỗng thì dùng ảnh mặc định
if (empty($current_avatar)) {
    $current_avatar = 'assets/images/default-avatar.png';
}

// 3. Làm sạch đường dẫn (Xóa ../ hoặc ./ ở đầu nếu có để tránh trùng lặp)
$clean_path = str_replace(['../', './'], '', $current_avatar);

// 4. Tạo đường dẫn hiển thị (Thêm ../ vì file này nằm trong thư mục con)
$avatar_display = $clean_path;

// 4. LẤY LỊCH SỬ XEM PHIM
$sql_history = "
    (SELECT 'movie' as type, m.movie_id as id, m.title, m.poster_url, w.watched_at 
     FROM watch_history w JOIN movies m ON w.watchable_id = m.movie_id 
     WHERE w.user_id = ? AND w.watchable_type = 'movie')
    UNION
    (SELECT 'series' as type, s.series_id as id, s.title, s.poster_url, w.watched_at 
     FROM watch_history w JOIN series s ON w.watchable_id = s.series_id 
     WHERE w.user_id = ? AND w.watchable_type = 'series')
    ORDER BY watched_at DESC LIMIT 6
";
try {
    $stmt_hist = $pdo->prepare($sql_history);
    $stmt_hist->execute([$user_id, $user_id]);
    $history = $stmt_hist->fetchAll();
} catch (PDOException $e) { $history = []; }

include '../includes/header.php';
?>

<div class="container mx-auto px-4 py-10 min-h-screen">
    
    <?php if ($message): ?>
        <div class="bg-green-600 text-white p-3 rounded mb-6 text-center font-bold animate-bounce"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-600 text-white p-3 rounded mb-6 text-center font-bold animate-pulse"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 space-y-6">
            
            <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700 text-center relative overflow-hidden">
                
                <form method="POST" enctype="multipart/form-data" id="avatarForm">
                    
                    <div class="relative w-36 h-36 mx-auto mb-4 group cursor-pointer" onclick="document.getElementById('fileInput').click();">
                        
                       <img id="avatarPreview" src="<?php echo htmlspecialchars($avatar_display); ?>?v=<?php echo time(); ?>"
                             alt="Avatar" 
                             class="w-36 h-36 rounded-full object-cover border-4 border-yellow-400 shadow-2xl transition duration-300 group-hover:opacity-50 group-hover:scale-105">
                        
                        <div class="absolute inset-0 flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                            <i class="fas fa-camera text-white text-3xl mb-2 drop-shadow-lg"></i>
                            <span class="text-white text-xs font-bold bg-black/50 px-2 py-1 rounded-full">Đổi ảnh</span>
                        </div>
                    </div>

                    <input type="file" id="fileInput" name="avatar_file" accept="image/*" class="hidden" onchange="previewImage(this)">
                    
                    <h2 class="text-2xl font-bold text-white mt-4"><?php echo htmlspecialchars($user['username']); ?></h2>
                    <p class="text-gray-400 mb-4"><?php echo htmlspecialchars($user['email']); ?></p>
                    
                    <div class="mb-4">
                        <?php if($user['role'] == 'admin'): ?>
                            <span class="bg-red-600/80 text-white text-xs font-bold px-3 py-1 rounded-full uppercase border border-red-500">Admin</span>
                        <?php else: ?>
                            <span class="bg-blue-600/80 text-white text-xs font-bold px-3 py-1 rounded-full uppercase border border-blue-500">Thành viên</span>
                        <?php endif; ?>
                    </div>

                    <button type="submit" name="update_avatar" id="saveAvatarBtn" class="hidden w-full bg-gradient-to-r from-yellow-400 to-yellow-600 hover:from-yellow-500 hover:to-yellow-700 text-gray-900 font-bold py-3 rounded-lg transition-all duration-300 transform hover:scale-[1.02] shadow-lg">
                        <i class="fas fa-save mr-2"></i> Lưu Ảnh Đại Diện Mới
                    </button>

                </form>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-gray-800 rounded-lg shadow-lg p-6 border border-gray-700 h-full">
                <h3 class="text-2xl font-bold text-white mb-6 flex items-center border-b border-gray-700 pb-4">
                    <span class="text-yellow-400 mr-3"><i class="fas fa-history"></i></span> Lịch sử xem gần đây
                </h3>

                <?php if (count($history) > 0): ?>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                        <?php foreach ($history as $item): ?>
                            <div class="bg-gray-900 rounded-xl overflow-hidden hover:scale-105 transition duration-300 shadow-xl relative group border border-gray-800">
                                <a href="<?php echo $item['type'] == 'movie' ? 'page/movie_details.php?id='.$item['id'] : 'page/series_details.php?id='.$item['id']; ?>" class="block h-full">
                                    
                                    <?php 
                                        $poster = $item['poster_url'];
                                        
                                        // 1. Nếu là link ngoài (http) -> Giữ nguyên
                                        if (strpos($poster, 'http') !== false) {
                                            $poster_src = $poster;
                                        } 
                                        // 2. Nếu là link nội bộ
                                        else {
                                            // Chỉ cần làm sạch đường dẫn (xóa ../ cũ nếu có)
                                            // KHÔNG ĐƯỢC THÊM '../' VÀO TRƯỚC VÌ HEADER ĐÃ CÓ THẺ <BASE>
                                            $clean_path = str_replace(['../', './'], '', $poster);
                                            
                                            // Đảm bảo không có dấu / ở đầu
                                            $clean_path = ltrim($clean_path, '/');
                                            
                                            $poster_src = $clean_path; // Kết quả: assets/images/ten_anh.jpg
                                        }
                                    ?>
                                    
                                    <div class="relative h-48 sm:h-64">
                                         <img src="<?php echo htmlspecialchars($poster_src); ?>" 
                                              alt="<?php echo htmlspecialchars($item['title']); ?>"
                                              class="w-full h-full object-cover opacity-75 group-hover:opacity-100 transition duration-500"
                                              onerror="this.onerror=null; this.src='https://via.placeholder.com/300x450?text=No+Image';">
                                         
                                         <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-transparent to-transparent opacity-80"></div>
                                    </div>
                                    
                                    <div class="p-4 absolute bottom-0 w-full">
                                        <h4 class="text-white font-bold text-sm sm:text-base truncate drop-shadow-md"><?php echo htmlspecialchars($item['title']); ?></h4>
                                        <p class="text-yellow-400 text-xs mt-1 flex items-center">
                                            <i class="far fa-clock mr-1"></i> <?php echo date('d/m H:i', strtotime($item['watched_at'])); ?>
                                        </p>
                                    </div>
                                    
                                    <div class="absolute top-3 right-3 bg-yellow-400/90 text-gray-900 text-xs font-extrabold px-2 py-1 rounded-md shadow-sm backdrop-blur-sm">
                                        <?php echo $item['type'] == 'movie' ? 'PHIM LẺ' : 'PHIM BỘ'; ?>
                                    </div>
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col items-center justify-center h-64 bg-gray-900/50 rounded-lg border-2 border-dashed border-gray-700">
                        <div class="text-5xl text-gray-600 mb-4"><i class="fas fa-film"></i></div>
                        <p class="text-gray-400 italic mb-4">Bạn chưa xem bộ phim nào cả.</p>
                        <a href="./page/Home.php" class="bg-yellow-400 text-gray-900 px-6 py-2 rounded-full font-bold hover:bg-yellow-300 transition shadow-lg">
                            Khám phá phim ngay
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        var fileExt = file.name.split('.').pop().toLowerCase();
        var allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        
        if (!allowed.includes(fileExt)) {
            alert("Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP)");
            input.value = '';
            return;
        }
        
        if (file.size > 5000000) {
            alert("Ảnh quá lớn (Tối đa 5MB)");
            input.value = '';
            return;
        }
        
        var reader = new FileReader();
        reader.onload = function (e) {
            var avatarImg = document.getElementById('avatarPreview');
            avatarImg.src = e.target.result;
            avatarImg.className = "w-36 h-36 rounded-full object-cover border-4 border-yellow-400 shadow-2xl transition duration-300 group-hover:opacity-50 group-hover:scale-105";
            
            var saveBtn = document.getElementById('saveAvatarBtn');
            saveBtn.classList.remove('hidden');
            saveBtn.classList.add('animate-bounce'); 
            setTimeout(() => { saveBtn.classList.remove('animate-bounce'); }, 1000);
        }
        reader.readAsDataURL(file);
    }
}
</script>

<?php include '../includes/footer.php'; ?>