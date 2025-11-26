<?php
// 1. KẾT NỐI CSDL VÀ HEADER
include '../includes/db_connect.php';
include '../includes/header.php';

// ------------------------------------------------------------------
// 2. LẤY DỮ LIỆU THỂ LOẠI (READ)
// ------------------------------------------------------------------

// Lấy ID từ URL (ví dụ: ...?id=1)
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: " . BASE_URL . "page/home.php");
    exit;
}
$genre_id = $_GET['id'];

$genre = null; // Thông tin thể loại
$movies = []; // Phim lẻ thuộc thể loại này
$series_list = []; // Phim bộ thuộc thể loại này

try {
    // Bước 2a: Lấy tên thể loại
    $stmt_genre = $pdo->prepare("SELECT name FROM genres WHERE genre_id = ?");
    $stmt_genre->execute([$genre_id]);
    $genre = $stmt_genre->fetch();

    if (!$genre) {
        // Nếu không tìm thấy thể loại
        echo "<main class='container mx-auto px-6 py-8 text-center text-red-400'>Không tìm thấy thể loại này.</main>";
        include '../includes/footer.php';
        exit;
    }
    $genre_name = $genre['name'];

    // Bước 2b: Lấy Phim Lẻ (movies) thuộc thể loại này
    // (Dùng JOIN 2 bảng: movies và movie_genres)
    $stmt_movies = $pdo->prepare("
        SELECT m.movie_id, m.title, m.poster_url
        FROM movies m
        JOIN movie_genres mg ON m.movie_id = mg.movie_id
        WHERE mg.genre_id = ?
        ORDER BY m.movie_id DESC
    ");
    $stmt_movies->execute([$genre_id]);
    $movies = $stmt_movies->fetchAll();

    // Bước 2c: Lấy Phim Bộ (series) thuộc thể loại này
    // (Dùng JOIN 2 bảng: series và series_genres)
    $stmt_series = $pdo->prepare("
        SELECT s.series_id, s.title, s.poster_url
        FROM series s
        JOIN series_genres sg ON s.series_id = sg.series_id
        WHERE sg.genre_id = ?
        ORDER BY s.series_id DESC
    ");
    $stmt_series->execute([$genre_id]);
    $series_list = $stmt_series->fetchAll();

} catch (PDOException $e) {
    echo "<main class='container mx-auto px-6 py-8 text-center text-red-400'>Lỗi CSDL: " . $e->getMessage() . "</main>";
    include '../includes/footer.php';
    exit;
}

?>

<main class="container mx-auto px-6 py-8">

    <h1 class="text-4xl font-bold text-white mb-8">
        Thể loại: 
        <span class="text-yellow-400"><?php echo htmlspecialchars($genre_name); ?></span>
    </h1>

    <section class="mb-10">
        <h2 class="text-3xl font-bold mb-6 text-yellow-400 border-l-4 border-yellow-400 pl-4">
            Phim Lẻ
        </h2>
        
        <?php if (empty($movies)): // Nếu không có phim lẻ nào ?>
            <div class="bg-gray-800 rounded-lg p-6">
                <p class="text-gray-400">Không tìm thấy Phim Lẻ nào thuộc thể loại này.</p>
            </div>
        <?php else: // Nếu có phim lẻ ?>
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
        <?php endif; ?>
    </section>
    
    <section>
        <h2 class="text-3xl font-bold mb-6 text-yellow-400 border-l-4 border-yellow-400 pl-4">
            Phim Bộ
        </h2>
        
        <?php if (empty($series_list)): // Nếu không có phim bộ nào ?>
            <div class="bg-gray-800 rounded-lg p-6">
                <p class="text-gray-400">Không tìm thấy Phim Bộ nào thuộc thể loại này.</p>
            </div>
        <?php else: // Nếu có phim bộ ?>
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
        <?php endif; ?>
    </section>

</main>

<?php
include '../includes/footer.php';
?>