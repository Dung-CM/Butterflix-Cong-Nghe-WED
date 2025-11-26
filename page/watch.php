<?php
// Bắt đầu session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';
require_once '../includes/history_logger.php'; // File lưu lịch sử

// 2. XÁC ĐỊNH LOẠI PHIM ĐANG XEM
$is_movie = isset($_GET['movie_id']);
$is_series = isset($_GET['episode_id']);

if (!$is_movie && !$is_series) {
    header("Location: home.php");
    exit;
}

// --- BIẾN CHUNG ĐỂ HIỂN THỊ ---
$video_title = "";
$sub_title = "";
$display_url = ""; // Đây là link sẽ chạy trong Player
$back_link = "";
$all_episodes = []; 

// ------------------------------------------------------------------
// HÀM HỖ TRỢ: Lấy link NHÚNG (Embed) từ link YouTube
// ------------------------------------------------------------------
function getYouTubeEmbedUrl($url) {
    if (!$url) return '';
    if (str_contains($url, 'watch?v=')) {
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        return isset($params['v']) ? 'https://www.youtube.com/embed/' . $params['v'] : '';
    }
    if (str_contains($url, 'youtu.be/')) {
         return 'https://www.youtube.com/embed/' . ltrim(parse_url($url, PHP_URL_PATH), '/');
    }
    return $url; // Nếu không phải YouTube, trả về nguyên gốc
}

// -----------------------------------------------------------
// TRƯỜNG HỢP A: PHIM LẺ (MOVIE)
// -----------------------------------------------------------
if ($is_movie) {
    $movie_id = $_GET['movie_id'];
    
    // Lấy thông tin phim (Bao gồm cả video_url vừa thêm)
    $stmt = $pdo->prepare("SELECT * FROM movies WHERE movie_id = ?");
    $stmt->execute([$movie_id]);
    $movie = $stmt->fetch();
    
    if (!$movie) die("Không tìm thấy phim.");

    // --- LOGIC QUAN TRỌNG: CHỌN LINK NÀO ĐỂ CHIẾU? ---
    // 1. Ưu tiên Link Phim Chính thức (video_url)
    if (!empty($movie['video_url'])) {
        $display_url = $movie['video_url'];
        // Nếu link phim chính là YouTube thì vẫn convert sang embed cho chắc
        if (str_contains($display_url, 'youtube') || str_contains($display_url, 'youtu.be')) {
            $display_url = getYouTubeEmbedUrl($display_url);
        }
    } 
    // 2. Nếu không có link phim, dùng Trailer chiếu đỡ
    else {
        $display_url = getYouTubeEmbedUrl($movie['trailer_url']);
    }

    $video_title = $movie['title'];
    $sub_title = "Phim Lẻ Full";
    $back_link = "page/movie_details.php?id=" . $movie_id;

    // LƯU LỊCH SỬ
    if (isset($_SESSION['user_id'])) {
        saveWatchHistory($pdo, $_SESSION['user_id'], $movie_id, 'movie');
    }
}

// -----------------------------------------------------------
// TRƯỜNG HỢP B: PHIM BỘ (SERIES / EPISODE)
// -----------------------------------------------------------
elseif ($is_series) {
    $episode_id = $_GET['episode_id'];
    
    $stmt = $pdo->prepare("
        SELECT e.*, s.series_id, s.title AS series_title
        FROM episodes e
        JOIN series s ON e.series_id = s.series_id
        WHERE e.episode_id = ?
    ");
    $stmt->execute([$episode_id]);
    $episode = $stmt->fetch();
    
    if (!$episode) die("Không tìm thấy tập phim.");

    $video_title = $episode['series_title'];
    $sub_title = "Tập " . $episode['episode_number'] . ($episode['title'] ? ": " . $episode['title'] : "");
    
    // Link tập phim (Cũng xử lý YouTube nếu cần)
    $display_url = $episode['video_url'];
    if (str_contains($display_url, 'youtube') || str_contains($display_url, 'youtu.be')) {
        $display_url = getYouTubeEmbedUrl($display_url);
    }

    $back_link = "page/series_details.php?id=" . $episode['series_id'];

    $stmt_all = $pdo->prepare("SELECT * FROM episodes WHERE series_id = ? ORDER BY episode_number ASC");
    $stmt_all->execute([$episode['series_id']]);
    $all_episodes = $stmt_all->fetchAll();

    if (isset($_SESSION['user_id'])) {
        saveWatchHistory($pdo, $_SESSION['user_id'], $episode['series_id'], 'series');
    }
}

include '../includes/header.php';
?>

<main class="container mx-auto px-6 py-8 min-h-screen">
    
    <div class="mb-6">
        <a href="<?php echo $back_link; ?>" class="text-gray-400 hover:text-yellow-400 transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Quay lại trang chi tiết
        </a>
        <h1 class="text-2xl md:text-3xl font-bold text-yellow-400 mt-4">
            Đang xem: <span class="text-white"><?php echo htmlspecialchars($video_title); ?></span>
        </h1>
        <h2 class="text-xl text-gray-300 mt-1">
            <?php echo htmlspecialchars($sub_title); ?>
        </h2>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">
        
        <div class="<?php echo $is_series ? 'lg:w-3/4' : 'w-full'; ?>">
            <div class="bg-black rounded-xl overflow-hidden shadow-2xl border border-gray-800 relative" style="padding-top: 56.25%;">
                <?php if ($display_url): ?>
                    <iframe 
                        class="absolute top-0 left-0 w-full h-full"
                        src="<?php echo htmlspecialchars($display_url); ?>" 
                        title="Video Player" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                <?php else: ?>
                    <div class="absolute top-0 left-0 w-full h-full flex items-center justify-center bg-gray-900 text-red-400">
                        <div class="text-center">
                            <i class="fas fa-video-slash text-4xl mb-2"></i><br>
                            Phim này chưa được cập nhật Link Video.
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if ($is_series): ?>
                <div class="flex justify-between mt-6">
                    <a href="<?php echo $back_link; ?>" class="bg-gray-800 text-gray-300 px-6 py-3 rounded-lg hover:bg-gray-700 transition">
                        <i class="fas fa-list"></i> Danh sách tập
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($is_series): ?>
        <div class="lg:w-1/4">
            <div class="bg-gray-800 rounded-xl shadow-lg border border-gray-700 flex flex-col h-full max-h-[600px]">
                <div class="p-4 border-b border-gray-700 bg-gray-900 rounded-t-xl">
                    <h3 class="text-lg font-bold text-yellow-400">
                        <i class="fas fa-list-ol mr-2"></i> Danh Sách Tập
                    </h3>
                </div>
                
                <div class="flex-1 overflow-y-auto p-2 space-y-2 custom-scrollbar">
                    <?php foreach ($all_episodes as $ep): ?>
                        <?php
                            $is_current = ($ep['episode_id'] == $_GET['episode_id']);
                        ?>
                        <a href="page/watch.php?episode_id=<?php echo $ep['episode_id']; ?>" 
                           class="block p-3 rounded-lg transition duration-200 flex items-center gap-3
                                  <?php echo $is_current ? 'bg-yellow-500 text-gray-900 font-bold shadow-md transform scale-[1.02]' : 'bg-gray-700 text-gray-300 hover:bg-gray-600 hover:text-white'; ?>">
                            
                            <div class="w-8 h-8 flex items-center justify-center rounded-full bg-black/20 font-mono text-sm">
                                <?php echo $ep['episode_number']; ?>
                            </div>
                            <div class="truncate">
                                <span class="block text-sm">Tập <?php echo $ep['episode_number']; ?></span>
                                <?php if (!empty($ep['title'])): ?>
                                    <span class="block text-xs opacity-80 truncate max-w-[150px]"><?php echo htmlspecialchars($ep['title']); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($is_current): ?>
                                <i class="fas fa-play-circle ml-auto text-lg"></i>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>

</main>

<?php include '../includes/footer.php'; ?>