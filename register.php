<?php
session_start();
require 'db.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    // Kiểm tra trống
    if ($username === "" || $password === "") {
        $error = "Vui lòng nhập đầy đủ thông tin!";
    } else {
        // Kiểm tra username/email đã tồn tại chưa
        $check = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $check->execute([$username, $email]);
        $exists = $check->fetch();

        if ($exists) {
            $error = "Tên đăng nhập hoặc email đã tồn tại!";
        } else {
            // Hash mật khẩu
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Thêm tài khoản
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashedPassword]);

            // Đăng ký xong → chuyển sang login
            $success = "Đăng ký thành công! Hãy đăng nhập.";
            header("Refresh: 1; url=login.php");
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light d-flex justify-content-center align-items-center vh-100">
<div class="card shadow p-4" style="width: 350px;">
    <h3 class="text-center mb-4">Đăng ký tài khoản</h3>

    <!-- Hiển thị lỗi -->
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Hiển thị thành công -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input name="username" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Email (không bắt buộc)</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button class="btn btn-success w-100">Đăng ký</button>

        <div class="text-center mt-3">
            <a href="login.php">Đã có tài khoản? Đăng nhập</a>
        </div>
    </form>
</div>
</body>
</html>
