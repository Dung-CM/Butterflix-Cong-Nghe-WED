<?php
function saveWatchHistory($pdo, $user_id, $item_id, $type) {
    try {
        // 1. Kiểm tra xem đã có trong lịch sử chưa
        $sql_check = "SELECT history_id FROM watch_history 
                      WHERE user_id = ? AND watchable_id = ? AND watchable_type = ?";
        $stmt = $pdo->prepare($sql_check);
        $stmt->execute([$user_id, $item_id, $type]);
        $existing = $stmt->fetch();

        if ($existing) {
            // 2A. Nếu CÓ -> Cập nhật thời gian xem mới nhất
            $sql_update = "UPDATE watch_history SET watched_at = NOW() WHERE history_id = ?";
            $pdo->prepare($sql_update)->execute([$existing['history_id']]);
        } else {
            // 2B. Nếu CHƯA -> Thêm mới
            $sql_insert = "INSERT INTO watch_history (user_id, watchable_id, watchable_type, watched_at) 
                           VALUES (?, ?, ?, NOW())";
            $pdo->prepare($sql_insert)->execute([$user_id, $item_id, $type]);
        }
    } catch (PDOException $e) {
        // Lỗi thì bỏ qua, không làm phiền người dùng
    }
}
?>