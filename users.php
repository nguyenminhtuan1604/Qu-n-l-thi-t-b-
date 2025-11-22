<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION["role"] != "admin") {
    die("Bạn không có quyền truy cập trang này!");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $u = trim($_POST["username"]);
    $p = trim($_POST["password"]);
    $r = trim($_POST["role"]);

    if ($u == "" || $p == "") {
        $message = "Vui lòng nhập đầy đủ thông tin!";
    } else {

        // kiểm tra username trùng
        $check = $conn->query("SELECT * FROM users WHERE username='$u'");

        if ($check && $check->num_rows > 0) {
            $message = "Tài khoản đã tồn tại!";
        } else {

            // không hash mật khẩu theo yêu cầu
            $sql = "INSERT INTO users (username, password, role)
                    VALUES ('$u', '$p', '$r')";

            if ($conn->query($sql) === TRUE) {
                $message = "Tạo tài khoản thành công!";
            } else {
                // SHOW lỗi SQL rõ ràng để bạn biết lỗi nằm ở đâu
                $message = "Lỗi SQL: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Quản lý tài khoản</title>
<link rel="stylesheet" href="style.css">

<style>
.info {
    margin-top: 10px;
    padding: 12px;
    background: #d1fae5;
    border: 1px solid #6ee7b7;
    color: #065f46;
    border-radius: 8px;
}
</style>
</head>
<body>

<div class="sidebar">
    <h2>Quản lý thiết bị</h2>
    <ul>
        <li><a href="index.php"> Danh sách</a></li>
        <li><a href="add.php"> Thêm thiết bị</a></li>
        <li><a href="stats.php"> Thống kê</a></li>
        <li><a href="settings.php"> Cài đặt</a></li>
        <li><a class="active" href="users.php"> Quản lý tài khoản</a></li>
        <li><a href="logout.php"> Đăng xuất</a></li>
    </ul>
</div>

<div class="content">
    <h2>Tạo tài khoản</h2>

    <?php if ($message): ?>
        <div class="info"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Tài khoản</label>
        <input type="text" name="username" required>

        <label>Mật khẩu</label>
        <input type="text" name="password" required>

        <label>Quyền</label>
        <select name="role">
            <option value="staff">Nhân viên</option>
            <option value="admin">Admin</option>
        </select>

        <button class="btn add">Tạo tài khoản</button>
    </form>
</div>

</body>
</html>
