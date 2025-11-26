<?php
// 1. KẾT NỐI CSDL VÀ HEADER
// Lưu ý: Đường dẫn phải dùng '../' để lùi ra 1 cấp
include '../includes/db_connect.php';
include '../includes/header.php';

// 2. TRUY VẤN DỮ LIỆU (READ)
$movies = [];
$series = [];
try {
    $stmt_movies = $pdo->query("SELECT movie_id, title, poster_url FROM movies ORDER BY movie_id DESC LIMIT 6");
    $movies = $stmt_movies->fetchAll();
    
    $stmt_series = $pdo->query("SELECT series_id, title, poster_url FROM series ORDER BY series_id DESC LIMIT 6");
    $series = $stmt_series->fetchAll();
} catch (PDOException $e) {
    echo "Lỗi truy vấn CSDL: " . $e->getMessage();
}
?>

<main class="container mx-auto px-6 py-8">

    <section class="mb-10">
        <div class="swiper main-slider rounded-lg overflow-hidden">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide">
                    <img src="assets/images/slider1.jpg" alt="Slider 1" class="w-full h-auto" style="aspect-ratio: 16 / 7; object-fit: cover;">
                </div>
                
                <div class="swiper-slide">
                    <img src="assets/images/slider2.jpg" alt="Slider 2" class="w-full h-auto" style="aspect-ratio: 16 / 7; object-fit: cover;">
                </div>
                
                <div class="swiper-slide">
                    <img src="assets/images/slider3.jpg" alt="Slider 3" class="w-full h-auto" style="aspect-ratio: 16 / 7; object-fit: cover;">
                </div>
                
                <div class="swiper-slide">
                    <img src="assets/images/slider4.jpg" alt="Slider 4" class="w-full h-auto" style="aspect-ratio: 16 / 7; object-fit: cover;">
                </div>

            </div>
            <div class="swiper-pagination"></div>
            
            <div class="swiper-button-prev text-yellow-400"></div>
            <div class="swiper-button-next text-yellow-400"></div>
        </div>
    </section>

    <section class="mb-10">
        <h2 class="text-3xl font-bold mb-6 text-yellow-400 border-l-4 border-yellow-400 pl-4">
            Phim Lẻ Mới
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php if (empty($movies)): ?>
                <p class="text-gray-400 col-span-full">Chưa có phim lẻ nào để hiển thị.</p>
            <?php else: ?>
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
            <?php endif; ?>
        </div>
    </section>
    
    <section>
        <h2 class="text-3xl font-bold mb-6 text-yellow-400 border-l-4 border-yellow-400 pl-4">
            Phim Bộ Mới
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php if (empty($series)): ?>
                <p class="text-gray-400 col-span-full">Chưa có phim bộ nào để hiển thị.</p>
            <?php else: ?>
                <?php foreach ($series as $s): ?>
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
            <?php endif; ?>
        </div>
    </section>

</main>

<div id="promo-modal-overlay" class="modal-overlay hidden"></div>

<div id="promo-modal-content" class="modal-content hidden">
    <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden max-w-lg w-full relative">
        <button id="promo-modal-close" 
                class="absolute top-2 right-2 text-gray-400 hover:text-white
                       bg-gray-900 bg-opacity-50 rounded-full p-2 z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <img src="assets/images/BannerQC.png" alt="Banner quảng cáo" class="w-full h-auto">
        
    </div>
</div>
<?php
// Lưu ý: Đường dẫn phải dùng '../'
include '../includes/footer.php';
?>