<?php
require 'includes/auth_check.php'; // Kiểm tra đã đăng nhập chưa
require 'db.php';

$user_id = $_SESSION["user_id"];

// Lấy ID task từ URL
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// Nếu ID không hợp lệ → quay về dashboard
if ($id <= 0) {
    header("Location: dashboard.php");
    exit;
}

// Kiểm tra task có tồn tại và thuộc về user không
$stmt = $pdo->prepare("
    SELECT id 
    FROM tasks 
    WHERE id = ? AND user_id = ?
");
$stmt->execute([$id, $user_id]);
$task = $stmt->fetch();

if (!$task) {
    // Không cho phép xóa task của người khác
    die("<h3 style='text-align:center; margin-top:50px;'>❌ Không tìm thấy công việc hoặc bạn không có quyền xóa.</h3>");
}

// Tiến hành xóa
$delete = $pdo->prepare("
    DELETE FROM tasks 
    WHERE id = ? AND user_id = ?
");
$delete->execute([$id, $user_id]);

// Chuyển về danh sách task
header("Location: dashboard.php?delete=success");
exit;
?>
