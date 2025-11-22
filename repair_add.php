<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("Thiếu ID thiết bị!");
}

$device_id = intval($_GET['id']);
$error = "";
$success = "";

// Lấy thông tin thiết bị
$device = $conn->query("SELECT * FROM thietbi WHERE id = $device_id")->fetch_assoc();
if (!$device) die("Thiết bị không tồn tại!");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nguoisua = $conn->real_escape_string($_POST['nguoisua']);
    $ngaysua = $conn->real_escape_string($_POST['ngaysua']);
    $chiphi  = intval($_POST['chiphi']);
    $mota    = $conn->real_escape_string($_POST['mota']);

    if ($nguoisua == "" || $ngaysua == "") {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } else {
        $sql = "
            INSERT INTO repair_history (device_id, nguoisua, ngaysua, chiphi, mota)
            VALUES ($device_id, '$nguoisua', '$ngaysua', $chiphi, '$mota')
        ";

        if ($conn->query($sql)) {
            $success = " Thêm lịch sử sửa thành công!";
        } else {
            $error = "Lỗi SQL: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Thêm lịch sử sửa chữa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="sidebar">
    <h2>Quản lý thiết bị</h2>
    <ul>
        <li><a href="index.php"> Danh sách</a></li>
        <li><a href="add.php"> Thêm thiết bị</a></li>
        <li><a href="stats.php"> Thống kê</a></li>
        <li><a href="settings.php">Cài đặt</a></li>
        <li><a href="users.php"> Quản lý tài khoản</a></li>
        <li><a href="logout.php"> Đăng xuất</a></li>
    </ul>
</div>

<div class="content">
    <h2> Thêm lịch sử sửa  <?= $device['ten'] ?></h2>

    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
    <?php if ($success): ?><div class="info"><?= $success ?></div><?php endif; ?>

    <form method="POST">

        <label>Người sửa</label>
        <input type="text" name="nguoisua" required>

        <label>Ngày sửa</label>
        <input type="date" name="ngaysua" required>

        <label>Chi phí (VNĐ)</label>
        <input type="number" name="chiphi" value="0">

        <label>Mô tả</label>
        <textarea name="mota" rows="4" style="width:100%; padding:10px;"></textarea>

        <button class="btn add">Lưu lịch sử</button>
        <a class="btn delete" href="repair_history.php?id=<?= $device_id ?>">Hủy</a>
    </form>

</div>

</body>
</html>
