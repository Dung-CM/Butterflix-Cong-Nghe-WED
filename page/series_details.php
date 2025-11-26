<?php
// 1. KẾT NỐI CSDL VÀ HEADER
include '../includes/db_connect.php';
include '../includes/header.php';

// --- GỌI FILE LỊCH SỬ ---
include '../includes/history_logger.php'; 

if (!isset($_GET['id'])) {
    echo "<p class='text-white text-center mt-10'>Không tìm thấy phim.</p>";
    include '../includes/footer.php';
    exit;
}
$series_id = $_GET['id'];

// --- LƯU LỊCH SỬ ---
if (isset($_SESSION['user_id'])) {
    saveWatchHistory($pdo, $_SESSION['user_id'], $series_id, 'series');
}

// ------------------------------------------------------------------
// HÀM HỖ TRỢ: Lấy link NHÚNG (Embed) từ link YouTube
// ------------------------------------------------------------------
function getYouTubeEmbedUrl($url) {
    if (!$url) return '';
    if (str_contains($url, 'watch?v=')) {
        $query_string = parse_url($url, PHP_URL_QUERY);
        parse_str($query_string, $params);
        if (isset($params['v'])) {
            return 'https://www.youtube.com/embed/' . $params['v'];
        }
    }
    if (str_contains($url, 'youtu.be/')) {
         $path = parse_url($url, PHP_URL_PATH);
         $video_id = ltrim($path, '/');
         return 'https://www.youtube.com/embed/' . $video_id;
    }
    return ''; 
}

// ------------------------------------------------------------------
// 2. LẤY DỮ LIỆU PHIM BỘ (READ)
// ------------------------------------------------------------------

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: home.php");
    exit;
}
$series_id = $_GET['id'];

$series = null; // Thông tin Phim Bộ
$genres = []; // Thể loại
$episodes = []; // Danh sách tập
$embed_url = '';

try {
    // Bước 2a: Lấy thông tin phim
    $stmt_series = $pdo->prepare("SELECT * FROM series WHERE series_id = ?");
    $stmt_series->execute([$series_id]);
    $series = $stmt_series->fetch();

    if (!$series) {
        echo "<main class='container mx-auto px-6 py-8 text-center text-red-400'>Không tìm thấy Phim Bộ này.</main>";
        include '../includes/footer.php';
        exit;
    }

    // Bước 2b: Lấy các thể loại
    $stmt_genres = $pdo->prepare("
        SELECT g.name 
        FROM genres g
        JOIN series_genres sg ON g.genre_id = sg.genre_id
        WHERE sg.series_id = ?
    ");
    $stmt_genres->execute([$series_id]);
    $genres = $stmt_genres->fetchAll(PDO::FETCH_COLUMN, 0);

    // Bước 2c: Lấy danh sách các tập phim
    $stmt_episodes = $pdo->prepare("
        SELECT episode_id, episode_number, title
        FROM episodes
        WHERE series_id = ?
        ORDER BY episode_number ASC
    ");
    $stmt_episodes->execute([$series_id]);
    $episodes = $stmt_episodes->fetchAll();

    // Bước 2d: Chuyển đổi link trailer
    $embed_url = getYouTubeEmbedUrl($series['trailer_url']);

} catch (PDOException $e) {
    echo "<main class='container mx-auto px-6 py-8 text-center text-red-400'>Lỗi CSDL: " . $e->getMessage() . "</main>";
    include '../includes/footer.php';
    exit;
}

?>

<main class="container mx-auto px-6 py-8">
    
    <section class="flex flex-col md:flex-row bg-gray-800 rounded-lg shadow-lg overflow-hidden">
        
        <div class="md:w-1/3">
            <?php 
                $poster = $series['poster_url'];
                $poster = str_replace(['../', './'], '', $poster);
            ?>
            <img src="<?php echo htmlspecialchars($poster); ?>" 
                 alt="<?php echo htmlspecialchars($series['title']); ?>" 
                 class="w-full h-auto object-cover"
                 onerror="this.src='assets/images/placeholder.png'">
        </div>
        
        <div class="md:w-2/3 p-8">
            <h1 class="text-4xl font-bold text-yellow-400 mb-4">
                <?php echo htmlspecialchars($series['title']); ?>
            </h1>
            
            <p class="text-gray-300 text-lg mb-6">
                <?php echo nl2br(htmlspecialchars($series['description'])); ?>
            </p>
            
            <div class="grid grid-cols-2 gap-4 mb-6 text-lg">
                <div>
                    <span class="font-semibold text-gray-400">Năm phát hành:</span>
                    <span class="ml-2"><?php echo htmlspecialchars($series['release_year']); ?></span>
                </div>
                <div>
                    <span class="font-semibold text-gray-400">Quốc gia:</span>
                    <span class="ml-2"><?php echo htmlspecialchars($series['country']); ?></span>
                </div>
            </div>
            
            <div class="mb-6">
                <span class="font-semibold text-gray-400 text-lg">Thể loại:</span>
                <div class="flex flex-wrap gap-2 mt-2">
                    <?php foreach ($genres as $genre_name): ?>
                        <span class="bg-gray-700 text-yellow-400 px-3 py-1 rounded-full text-sm">
                            <?php echo htmlspecialchars($genre_name); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <div class="mt-8 p-5 bg-gray-800 rounded-xl border border-gray-700 shadow-lg">
                <h3 class="text-xl font-bold text-yellow-400 mb-3 flex items-center">
                    <i class="fas fa-star mr-2"></i> Đánh Giá Phim
                </h3>

                <?php
                // 1. TÍNH ĐIỂM TRUNG BÌNH (item_type = 'series')
                $stmt_avg = $pdo->prepare("SELECT AVG(rating) as avg_score, COUNT(*) as total_votes 
                                           FROM ratings 
                                           WHERE rateable_id = ? AND rateable_type = 'series'");
                $stmt_avg->execute([$series_id]);
                $rating_data = $stmt_avg->fetch();
                
                $avg_score = round($rating_data['avg_score'] ?? 0, 1);
                $total_votes = $rating_data['total_votes'];

                // 2. LẤY ĐIỂM CỦA TÔI
                $my_rating = 0;
                if (isset($_SESSION['user_id'])) {
                    $stmt_my = $pdo->prepare("SELECT rating FROM ratings 
                                              WHERE user_id = ? AND rateable_id = ? AND rateable_type = 'series'");
                    $stmt_my->execute([$_SESSION['user_id'], $series_id]);
                    $my_rating = $stmt_my->fetchColumn() ?: 0;
                }
                ?>

                <div class="flex items-center gap-6">
                    <div class="text-center">
                        <div class="text-5xl font-extrabold text-white"><?php echo $avg_score; ?><span class="text-2xl text-gray-500">/5</span></div>
                        <div class="text-sm text-gray-400 mt-1"><?php echo $total_votes; ?> lượt đánh giá</div>
                    </div>

                    <div class="flex-1 border-l border-gray-600 pl-6">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <p class="text-gray-300 text-sm mb-2">
                                <?php echo ($my_rating > 0) ? "Bạn đã chấm <b class='text-yellow-400'>$my_rating sao</b>." : "Bạn thấy phim này thế nào?"; ?>
                            </p>
                            
                            <form action="page/submit_rating.php" method="POST">
                                <input type="hidden" name="item_id" value="<?php echo $series_id; ?>">
                                <input type="hidden" name="item_type" value="series">
                                
                                <div class="flex gap-2">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <button type="submit" name="rating" value="<?php echo $i; ?>" 
                                                class="text-3xl focus:outline-none transition transform hover:scale-125
                                                <?php echo ($i <= $my_rating) ? 'text-yellow-400' : 'text-gray-600 hover:text-yellow-400'; ?>"
                                                title="Chấm <?php echo $i; ?> sao">
                                            ★
                                        </button>
                                    <?php endfor; ?>
                                </div>
                            </form>
                        <?php else: ?>
                            <p class="text-gray-400 text-sm">
                                Vui lòng <a href="../login.php" class="text-yellow-400 underline hover:text-yellow-300">đăng nhập</a> để đánh giá.
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
    </section>

    <section class="mt-10">
        <h2 class="text-3xl font-bold text-yellow-400 mb-6 border-l-4 border-yellow-400 pl-4">
            Danh Sách Tập Phim
        </h2>
        
        <div class="bg-gray-800 rounded-lg shadow-lg p-6">
            <?php if (empty($episodes)): ?>
                <p class="text-center text-gray-500 text-lg">
                    Hiện chưa có tập phim nào cho Phim Bộ này.
                </p>
            <?php else: ?>
                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                    <?php foreach ($episodes as $episode): ?>
                        <a href="page/watch.php?episode_id=<?php echo $episode['episode_id']; ?>" 
                           class="block bg-gray-700 text-white text-center font-semibold p-4 rounded-lg
                                  hover:bg-yellow-400 hover:text-gray-900 transition duration-200">
                            Tập <?php echo htmlspecialchars($episode['episode_number']); ?>
                            <?php if (!empty($episode['title'])): ?>
                                <span class="block text-xs font-normal truncate"><?php echo htmlspecialchars($episode['title']); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>


    <section class="mt-10">
        <h2 class="text-3xl font-bold text-yellow-400 mb-6 border-l-4 border-yellow-400 pl-4">
            Trailer Phim
        </h2>
        
        <?php if ($embed_url): ?>
            <div class="bg-gray-800 rounded-lg p-4 shadow-lg">
                <iframe 
                    class="w-full aspect-video rounded-lg"
                    src="<?php echo $embed_url; ?>" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            </div>
        <?php else: ?>
            <div class="bg-gray-800 rounded-lg p-10 text-center text-gray-500 shadow-lg">
                <p>Trailer không có sẵn cho phim này.</p>
            </div>
        <?php endif; ?>
        
    </section>

    <section class="container mx-auto px-6 mt-12 mb-12 max-w-5xl">
        <h3 class="text-2xl font-bold text-yellow-400 mb-6 border-l-4 border-yellow-400 pl-4">
            Bình Luận & Thảo Luận
        </h3>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="bg-green-600 text-white p-3 rounded-lg mb-4">
                <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="bg-red-600 text-white p-3 rounded-lg mb-4">
                <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="bg-gray-800 rounded-lg p-6 mb-8 shadow-lg border border-gray-700">
            <?php if (isset($_SESSION['user_id'])): ?>
                <form action="submit_comment.php" method="POST">
                    <input type="hidden" name="item_id" value="<?php echo $series_id; ?>">
                    <input type="hidden" name="item_type" value="series"> 
                    
                    <div class="flex items-start space-x-4">
                        <?php 
                        // Lấy avatar và xóa ../ nếu có
                        $stmt_avatar = $pdo->prepare("SELECT avatar_url FROM users WHERE user_id = ?");
                        $stmt_avatar->execute([$_SESSION['user_id']]);
                        $user_avatar = $stmt_avatar->fetchColumn();
                        
                        $my_avatar = !empty($user_avatar) ? $user_avatar : 'assets/images/default-avatar.png';
                        $my_avatar = str_replace(['../', './'], '', $my_avatar);
                        ?>
                        <img src="<?php echo htmlspecialchars($my_avatar); ?>" 
                             class="w-10 h-10 rounded-full object-cover border border-gray-600" 
                             onerror="this.src='assets/images/default-avatar.png'"
                             alt="Avatar">
                        
                        <div class="flex-1">
                            <textarea name="content" rows="3" required
                                class="w-full bg-gray-700 text-white rounded-lg p-3 border border-gray-600 focus:border-yellow-400 focus:outline-none placeholder-gray-400 transition"
                                placeholder="Chia sẻ cảm nghĩ về bộ phim này..."></textarea>
                            <div class="text-right mt-2">
                                <button type="submit" class="bg-yellow-400 text-gray-900 font-bold px-6 py-2 rounded-lg hover:bg-yellow-300 transition shadow-lg">
                                    Gửi Bình Luận
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            <?php else: ?>
                <div class="text-center py-6 bg-gray-700/50 rounded-lg">
                    <p class="text-gray-300 mb-3">Bạn cần đăng nhập để tham gia bình luận.</p>
                    <a href="../login.php" class="inline-block bg-blue-600 text-white px-6 py-2 rounded-full font-bold hover:bg-blue-500 transition">Đăng Nhập Ngay</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="space-y-6">
            <?php
            // LẤY BÌNH LUẬN PHIM BỘ
            $stmt_cmt = $pdo->prepare("
                SELECT c.*, u.username, u.avatar_url 
                FROM comments c 
                JOIN users u ON c.user_id = u.user_id 
                WHERE c.commentable_id = ? AND c.commentable_type = 'series' 
                ORDER BY c.created_at DESC
            ");
            $stmt_cmt->execute([$series_id]);
            $comments = $stmt_cmt->fetchAll();
            ?>

            <?php if (count($comments) > 0): ?>
                <?php foreach ($comments as $cmt): ?>
                    <div class="flex space-x-4 animate-fade-in-up">
                        <?php 
                        $user_avt = !empty($cmt['avatar_url']) ? $cmt['avatar_url'] : 'assets/images/default-avatar.png';
                        // Xóa ../ nếu có để hiển thị đúng với base href
                        $user_avt = str_replace(['../', './'], '', $user_avt);
                        ?>
                        <div class="flex-shrink-0">
                            <img src="<?php echo htmlspecialchars($user_avt); ?>" 
                                 class="w-10 h-10 rounded-full object-cover border-2 border-gray-600" 
                                 onerror="this.src='assets/images/default-avatar.png'"
                                 alt="<?php echo htmlspecialchars($cmt['username']); ?>">
                        </div>
                        
                        <div class="flex-1 bg-gray-800 p-4 rounded-xl border border-gray-700 shadow-sm">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="font-bold text-yellow-400 text-sm"><?php echo htmlspecialchars($cmt['username']); ?></h4>
                                <span class="text-gray-500 text-xs"><?php echo date('d/m/Y H:i', strtotime($cmt['created_at'])); ?></span>
                            </div>
                            <p class="text-gray-300 text-sm leading-relaxed whitespace-pre-wrap"><?php echo htmlspecialchars($cmt['content']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-center text-gray-500 py-8 italic border border-dashed border-gray-700 rounded-lg">
                    Chưa có bình luận nào. Hãy là người đầu tiên!
                </div>
            <?php endif; ?>
        </div>
    </section>

</main>

<?php
include '../includes/footer.php';
?>