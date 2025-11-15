<?php
require 'includes/auth_check.php';
require 'db.php';

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $desc = $_POST["description"];
    $due = $_POST["due_date"];

    $stmt = $pdo->prepare("INSERT INTO tasks (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $desc, $due]);

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Thêm công việc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card shadow p-4" style="max-width: 600px; width: 100%;">
        <h3 class="mb-4 text-center">Thêm công việc</h3>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Ngày hết hạn</label>
                <input type="date" name="due_date" class="form-control">
            </div>

            <button class="btn btn-success">Thêm</button>
            <a href="dashboard.php" class="btn btn-secondary">Hủy</a>

        </form>
    </div>
</div>

</body>
</html>
