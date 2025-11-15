<?php
require 'includes/auth_check.php';
require 'db.php';

$user_id = $_SESSION["user_id"];
$id = $_GET["id"] ?? 0;

// Lấy dữ liệu task
$stmt = $pdo->prepare("SELECT * FROM tasks WHERE id = ? AND user_id = ?");
stmt->execute([$id, $user_id]);
$task = $stmt->fetch();

if (!$task) {
    die("Không tìm thấy công việc hoặc bạn không có quyền sửa.");
}

// Xử lý cập nhật
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $due = $_POST["due_date"];
    $status = $_POST["status"];

    $update = $pdo->prepare("UPDATE tasks 
                             SET title = ?, description = ?, due_date = ?, status = ?
                             WHERE id = ? AND user_id = ?");
    $update->execute([$title, $desc, $due, $status, $id, $user_id]);

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sửa công việc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow p-4">
        <h3 class="mb-4">Sửa công việc</h3>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input name="title" value="<?= $task['title'] ?>" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control"><?= $task['description'] ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày hết hạn</label>
                <input type="date" name="due_date" value="<?= $task['due_date'] ?>" class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="pending"     <?= $task['status']=='pending'?'selected':'' ?>>Đang chờ</option>
                    <option value="in_progress" <?= $task['status']=='in_progress'?'selected':'' ?>>Đang làm</option>
                    <option value="completed"   <?= $task['status']=='completed'?'selected':'' ?>>Hoàn thành</option>
                </select>
            </div>

            <button class="btn btn-primary">Cập nhật</button>
            <a href="dashboard.php" class="btn btn-secondary">Hủy</a>
        </form>
    </div>
</div>

</body>
</html>
