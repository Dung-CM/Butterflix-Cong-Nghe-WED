<?php
session_start();
require_once '../includes/db_connect.php';

// 1. Chặn khách
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $item_id = $_POST['item_id'];
    $item_type = $_POST['item_type']; // 'movie' hoặc 'series'
    $rating = intval($_POST['rating']); // Đảm bảo là số nguyên

    // Validate điểm số (1 đến 5)
    if ($rating < 1 || $rating > 5) {
        die("Điểm đánh giá không hợp lệ.");
    }

    // Xác định link quay lại
    $redirect_url = ($item_type == 'movie') 
        ? "movie_details.php?id=$item_id" 
        : "series_details.php?id=$item_id";

    try {
        // 2. KIỂM TRA: User này đã đánh giá phim này chưa?
        // (Lưu ý tên cột: rateable_id và rateable_type. Nếu DB bạn tên khác hãy sửa ở đây)
        $checkSql = "SELECT rating_id FROM ratings 
                     WHERE user_id = ? AND rateable_id = ? AND rateable_type = ?";
        $stmt = $pdo->prepare($checkSql);
        $stmt->execute([$user_id, $item_id, $item_type]);
        $existing = $stmt->fetch();

        if ($existing) {
            // 3A. NẾU CÓ RỒI -> CẬP NHẬT (UPDATE)
            $updateSql = "UPDATE ratings SET rating = ?, created_at = NOW() 
                          WHERE rating_id = ?";
            $pdo->prepare($updateSql)->execute([$rating, $existing['rating_id']]);
            $_SESSION['success'] = "Đã cập nhật đánh giá thành công!";
        } else {
            // 3B. NẾU CHƯA CÓ -> THÊM MỚI (INSERT)
            $insertSql = "INSERT INTO ratings (user_id, rateable_id, rateable_type, rating, created_at) 
                          VALUES (?, ?, ?, ?, NOW())";
            $pdo->prepare($insertSql)->execute([$user_id, $item_id, $item_type, $rating]);
            $_SESSION['success'] = "Cảm ơn bạn đã đánh giá!";
        }

        header("Location: $redirect_url");
        exit;

    } catch (PDOException $e) {
        // Nếu lỗi, khả năng cao là do tên cột trong DB không khớp với code
        die("Lỗi CSDL: " . $e->getMessage() . "<br>Hãy kiểm tra lại tên cột trong bảng ratings.");
    }
}
?>