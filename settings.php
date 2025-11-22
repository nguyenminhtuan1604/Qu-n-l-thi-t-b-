<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$is_admin = ($_SESSION["role"] === "admin");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Cài đặt hệ thống</title>
    <link rel="stylesheet" href="style.css">

    <style>
        .settings-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .setting-card {
            background: var(--card-bg);
            padding: 22px;
            border-radius: 14px;
            margin-bottom: 22px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            border: 1px solid var(--border);
        }

        .setting-card h3 {
            margin-bottom: 15px;
            font-size: 19px;
            color: var(--primary);
        }

        .export-btn {
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Quản lý thiết bị</h2>
    <ul>
        <li><a href="index.php"> Danh sách</a></li>
        <li><a href="add.php"> Thêm thiết bị</a></li>
        <li><a href="stats.php"> Thống kê</a></li>
        <li><a class="active" href="settings.php"> Cài đặt</a></li>

        <?php if ($is_admin): ?>
            <li><a href="users.php"> Quản lý tài khoản</a></li>
        <?php endif; ?>

        <li><a href="logout.php"> Đăng xuất</a></li>
    </ul>
</div>


<!-- MAIN CONTENT -->
<div class="content">

    <!-- TITLE -->
    <div class="settings-title">
        <i></i> Cài đặt hệ thống
    </div>

    <!-- A. Giao diện -->
    <div class="setting-card">
        <h3>A. Giao diện</h3>
        <label style="display:flex; align-items:center; gap:10px;">
            <input type="checkbox" checked disabled>
            <span>Hiển thị cột <b>“Người sửa”</b> trong danh sách thiết bị</span>
        </label>
    </div>

    <!-- B. Xuất dữ liệu -->
    <div class="setting-card">
        <h3>B. Xuất dữ liệu</h3>
        <p>Xuất toàn bộ danh sách thiết bị ra file Excel (.xls)</p>

        <a href="export_excel.php" class="btn add export-btn"> Xuất Excel</a>
    </div>

</div>

</body>
</html>
