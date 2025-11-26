<?php
include '../includes/db_connect.php';
include '../includes/header.php';

// 1. LẤY THAM SỐ TỪ URL
// type: 'movie' (phim lẻ) hoặc 'series' (phim bộ)
// sort: 'views' (xem nhiều) hoặc 'rating' (đánh giá cao)
$type = $_GET['type'] ?? 'all'; 
$sort = $_GET['sort'] ?? 'newest';

$title_page = "";
$movies = [];
$series_list = [];

try {
    // -----------------------------------------------------------
    // TRƯỜNG HỢP 1: PHIM LẺ (Phim Lẻ / Xem Nhiều / Đánh Giá Cao)
    // -----------------------------------------------------------
    if ($type == 'movie' || $type == 'all') {
        $sql = "SELECT movie_id, title, poster_url, views, average_rating FROM movies";
        
        // Xử lý sắp xếp
        if ($sort == 'views') {
            $sql .= " ORDER BY views DESC LIMIT 12";
            $title_page = "Phim Lẻ Xem Nhiều Nhất";
        } elseif ($sort == 'rating') {
            $sql .= " ORDER BY average_rating DESC LIMIT 12";
            $title_page = "Phim Lẻ Được Đánh Giá Cao";
        } else {
            $sql .= " ORDER BY movie_id DESC LIMIT 18"; // Mặc định: Phim mới
            $title_page = ($type == 'movie') ? "Phim Lẻ Mới Cập Nhật" : $title_page;
        }
        
        $movies = $pdo->query($sql)->fetchAll();
    }

    // -----------------------------------------------------------
    // TRƯỜNG HỢP 2: PHIM BỘ (Phim Bộ / Xem Nhiều / Đánh Giá Cao)
    // -----------------------------------------------------------
    if ($type == 'series' || $type == 'all') {
        $sql = "SELECT series_id, title, poster_url, views, average_rating FROM series";
        
        if ($sort == 'views') {
            $sql .= " ORDER BY views DESC LIMIT 12";
            $title_page = ($type == 'series') ? "Phim Bộ Xem Nhiều Nhất" : "Phim Xem Nhiều Nhất";
        } elseif ($sort == 'rating') {
            $sql .= " ORDER BY average_rating DESC LIMIT 12";
            $title_page = ($type == 'series') ? "Phim Bộ Được Đánh Giá Cao" : "Phim Được Đánh Giá Cao";
        } else {
            $sql .= " ORDER BY series_id DESC LIMIT 18";
            $title_page = ($type == 'series') ? "Phim Bộ Mới Cập Nhật" : $title_page;
        }

        $series_list = $pdo->query($sql)->fetchAll();
    }

} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
}
?>

<main class="container mx-auto px-6 py-8">
    
    <h1 class="text-3xl font-bold text-yellow-400 mb-8 border-b border-gray-700 pb-4">
        <?php echo htmlspecialchars($title_page); ?>
    </h1>

    <?php if (!empty($movies)): ?>
        <section class="mb-12">
            <?php if ($type == 'all'): ?>
                <h2 class="text-2xl font-bold text-white mb-6 border-l-4 border-yellow-400 pl-3">Phim Lẻ</h2>
            <?php endif; ?>
            
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php foreach ($movies as $movie): ?>
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg transform hover:-translate-y-2 transition-transform duration-300 group">
                        <a href="page/movie_details.php?id=<?php echo $movie['movie_id']; ?>" class="relative block">
                            <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" class="w-full h-auto" style="aspect-ratio: 2 / 3; object-fit: cover;">
                            
                            <div class="absolute top-0 left-0 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded-br-lg">
                                ⭐ <?php echo $movie['average_rating'] > 0 ? $movie['average_rating'] : 'N/A'; ?>
                            </div>
                            <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black to-transparent p-4 pt-10 opacity-0 group-hover:opacity-100 transition-opacity">
                                <p class="text-yellow-400 text-xs font-bold">
                                    👁 <?php echo number_format($movie['views']); ?> lượt xem
                                </p>
                            </div>
                        </a>
                        <div class="p-3">
                            <h3 class="font-bold text-sm text-white truncate hover:text-yellow-400 transition">
                                <a href="page/movie_details.php?id=<?php echo $movie['movie_id']; ?>">
                                    <?php echo htmlspecialchars($movie['title']); ?>
                                </a>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($series_list)): ?>
        <section>
            <?php if ($type == 'all'): ?>
                <h2 class="text-2xl font-bold text-white mb-6 border-l-4 border-yellow-400 pl-3">Phim Bộ</h2>
            <?php endif; ?>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php foreach ($series_list as $s): ?>
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg transform hover:-translate-y-2 transition-transform duration-300 group">
                        <a href="page/series_details.php?id=<?php echo $s['series_id']; ?>" class="relative block">
                            <img src="<?php echo htmlspecialchars($s['poster_url']); ?>" alt="<?php echo htmlspecialchars($s['title']); ?>" class="w-full h-auto" style="aspect-ratio: 2 / 3; object-fit: cover;">
                             <div class="absolute top-0 left-0 bg-black bg-opacity-60 text-white text-xs px-2 py-1 rounded-br-lg">
                                ⭐ <?php echo $s['average_rating'] > 0 ? $s['average_rating'] : 'N/A'; ?>
                            </div>
                            <div class="absolute bottom-0 left-0 w-full bg-gradient-to-t from-black to-transparent p-4 pt-10 opacity-0 group-hover:opacity-100 transition-opacity">
                                <p class="text-yellow-400 text-xs font-bold">
                                    👁 <?php echo number_format($s['views']); ?> lượt xem
                                </p>
                            </div>
                        </a>
                        <div class="p-3">
                            <h3 class="font-bold text-sm text-white truncate hover:text-yellow-400 transition">
                                <a href="page/series_details.php?id=<?php echo $s['series_id']; ?>">
                                    <?php echo htmlspecialchars($s['title']); ?>
                                </a>
                            </h3>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (empty($movies) && empty($series_list)): ?>
        <div class="text-center py-10 text-gray-500">Chưa có dữ liệu cho mục này.</div>
    <?php endif; ?>

</main>

<?php include '../includes/footer.php'; ?>