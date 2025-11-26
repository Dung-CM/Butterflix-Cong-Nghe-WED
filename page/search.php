<?php
// 1. KẾT NỐI CSDL VÀ HEADER
include '../includes/db_connect.php';
include '../includes/header.php';

// ------------------------------------------------------------------
// 2. LẤY DỮ LIỆU TÌM KIẾM (READ)
// ------------------------------------------------------------------

$search_query = '';
$movies = []; // Phim lẻ
$series_list = []; // Phim bộ

// Lấy 'query' từ URL (ví dụ: ...?query=naruto)
if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    
    $search_query = trim($_GET['query']);
    
    // Chuẩn bị $search_term để dùng trong LIKE
    // '%naruto%' - nghĩa là tìm bất cứ đâu có chữ 'naruto'
    $search_term = '%' . $search_query . '%';

    try {
        // Bước 2a: Tìm trong Phim Lẻ (movies)
        $stmt_movies = $pdo->prepare("
            SELECT movie_id, title, poster_url
            FROM movies
            WHERE title LIKE ?
        ");
        $stmt_movies->execute([$search_term]);
        $movies = $stmt_movies->fetchAll();

        // Bước 2b: Tìm trong Phim Bộ (series)
        $stmt_series = $pdo->prepare("
            SELECT series_id, title, poster_url
            FROM series
            WHERE title LIKE ?
        ");
        $stmt_series->execute([$search_term]);
        $series_list = $stmt_series->fetchAll();

    } catch (PDOException $e) {
        echo "<main class='container mx-auto px-6 py-8 text-center text-red-400'>Lỗi CSDL: " . $e->getMessage() . "</main>";
        include '../includes/footer.php';
        exit;
    }

} else {
    // Nếu không gõ gì mà bấm search
    $search_query = '';
}

?>

<main class="container mx-auto px-6 py-8">

    <h1 class="text-4xl font-bold text-white mb-8">
        Kết quả tìm kiếm cho: 
        <span class="text-yellow-400"><?php echo htmlspecialchars($search_query); ?></span>
    </h1>

    <?php
    // Kiểm tra xem có kết quả nào không
    if (empty($movies) && empty($series_list) && !empty($search_query)) {
        echo "<div class='bg-gray-800 rounded-lg p-6'>
                <p class='text-gray-400 text-lg'>Không tìm thấy kết quả nào phù hợp.</p>
             </div>";
    } elseif (empty($search_query)) {
        echo "<div class='bg-gray-800 rounded-lg p-6'>
                <p class='text-gray-400 text-lg'>Vui lòng nhập từ khóa để tìm kiếm.</p>
             </div>";
    }
    ?>

    <?php if (!empty($movies)): // Chỉ hiển thị nếu có phim lẻ ?>
        <section class="mb-10">
            <h2 class="text-3xl font-bold mb-6 text-yellow-400 border-l-4 border-yellow-400 pl-4">
                Phim Lẻ
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php foreach ($movies as $movie): ?>
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg transform hover:-translate-y-2 transition-transform duration-300">
                        <a href="page/movie_details.php?id=<?php echo $movie['movie_id']; ?>">
                            <img src="<?php echo htmlspecialchars($movie['poster_url']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" class="w-full h-auto" style="aspect-ratio: 2 / 3; object-fit: cover;">
                            <div class="p-4">
                                <h3 class="font-bold text-md truncate" title="<?php echo htmlspecialchars($movie['title']); ?>">
                                    <?php echo htmlspecialchars($movie['title']); ?>
                                </h3>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
    
    <?php if (!empty($series_list)): // Chỉ hiển thị nếu có phim bộ ?>
        <section>
            <h2 class="text-3xl font-bold mb-6 text-yellow-400 border-l-4 border-yellow-400 pl-4">
                Phim Bộ
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
                <?php foreach ($series_list as $s): ?>
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg transform hover:-translate-y-2 transition-transform duration-300">
                        <a href="page/series_details.php?id=<?php echo $s['series_id']; ?>">
                            <img src="<?php echo htmlspecialchars($s['poster_url']); ?>" alt="<?php echo htmlspecialchars($s['title']); ?>" class="w-full h-auto" style="aspect-ratio: 2 / 3; object-fit: cover;">
                            <div class="p-4">
                                <h3 class="font-bold text-md truncate" title="<?php echo htmlspecialchars($s['title']); ?>">
                                    <?php echo htmlspecialchars($s['title']); ?>
                                </h3>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php
include '../includes/footer.php';
?>