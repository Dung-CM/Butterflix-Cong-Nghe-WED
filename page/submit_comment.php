<?php
session_start();
include '../includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$item_id = $_POST['item_id'] ?? '';
$item_type = $_POST['item_type'] ?? '';
$content = trim($_POST['content'] ?? '');

if (empty($content) || empty($item_id) || empty($item_type)) {
    $_SESSION['error'] = "Vui lòng nhập nội dung bình luận";
    header("Location: " . $_SERVER['HTTP_REFERER']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        INSERT INTO comments (user_id, content, commentable_id, commentable_type, created_at) 
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$user_id, $content, $item_id, $item_type]);
    
    $_SESSION['success'] = "Bình luận đã được gửi thành công!";
    
} catch (PDOException $e) {
    $_SESSION['error'] = "Lỗi khi gửi bình luận: " . $e->getMessage();
}

// Quay lại trang trước đó
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
?>