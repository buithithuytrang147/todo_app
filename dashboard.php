<?php
require 'includes/auth_check.php';
require 'db.php';

$user_id = $_SESSION["user_id"];

// Lấy dữ liệu tìm kiếm & lọc
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$sort = $_GET['sort'] ?? 'asc';

// Query cơ bản
$query = "SELECT * FROM tasks WHERE user_id = ?";
$params = [$user_id];

// Tìm kiếm theo tiêu đề
if ($search !== '') {
    $query .= " AND title LIKE ?";
    $params[] = "%$search%";
}

// Lọc trạng thái
if ($status !== '') {
    $query .= " AND status = ?";
    $params[] = $status;
}

// Sắp xếp hạn
$query .= " ORDER BY due_date " . ($sort == "desc" ? "DESC" : "ASC");

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Quản lý công việc</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary px-3">
    <span class="navbar-brand">To-Do App</span>
    <a href="logout.php" class="btn btn-light">Đăng xuất</a>
</nav>

<div class="container mt-4">

    <!-- ALERT THÔNG BÁO -->
    <?php if (isset($_GET['add'])): ?>
        <div class="alert alert-success">✔ Thêm công việc thành công!</div>
    <?php endif; ?>

    <?php if (isset($_GET['edit'])): ?>
        <div class="alert alert-info">✔ Cập nhật công việc thành công!</div>
    <?php endif; ?>

    <?php if (isset($_GET['delete'])): ?>
        <div class="alert alert-danger">✔ Xóa công việc thành công!</div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-3">
        <h3>Công việc của bạn</h3>
        <a href="add_task.php" class="btn btn-success">+ Thêm công việc</a>
    </div>

    <!-- FORM LỌC + TÌM KIẾM -->
    <form method="GET" class="row mb-4">

        <div class="col-md-4">
            <input type="text" name="search" placeholder="Tìm kiếm..." value="<?= $search ?>"
                   class="form-control">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Tất cả trạng thái</option>
                <option value="pending"     <?= $status === "pending" ? "selected" : "" ?>>Đang chờ</option>
                <option value="in_progress" <?= $status === "in_progress" ? "selected" : "" ?>>Đang làm</option>
                <option value="completed"   <?= $status === "completed" ? "selected" : "" ?>>Hoàn thành</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="sort" class="form-select">
                <option value="asc"  <?= $sort === "asc" ? "selected" : "" ?>>Sớm nhất</option>
                <option value="desc" <?= $sort === "desc" ? "selected" : "" ?>>Muộn nhất</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Lọc</button>
        </div>
    </form>

    <table class="table table-hover shadow-sm bg-white">
        <thead class="table-primary">
        <tr>
            <th>Tiêu đề</th>
            <th>Ngày hết hạn</th>
            <th>Trạng thái</th>
            <th style="width: 150px;">Hành động</th>
        </tr>
        </thead>

        <tbody>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= $task["title"] ?></td>
            <td><?= $task["due_date"] ?></td>
            <td>
                <?php if ($task["status"] == "pending") : ?>
                    <span class="badge bg-warning">Đang chờ</span>
                <?php elseif ($task["status"] == "in_progress") : ?>
                    <span class="badge bg-info">Đang làm</span>
                <?php else : ?>
                    <span class="badge bg-success">Hoàn thành</span>
                <?php endif; ?>
            </td>

            <td>
                <a href="edit_task.php?id=<?= $task['id'] ?>&edit=1" class="btn btn-sm btn-primary">Sửa</a>

                <a href="delete_task.php?id=<?= $task['id'] ?>&delete=1"
                   onclick="return confirm('Bạn muốn xóa công việc này?')"
                   class="btn btn-sm btn-danger">Xóa</a>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
