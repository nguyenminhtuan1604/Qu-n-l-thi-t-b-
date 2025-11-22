<?php
session_start();
include "db.php";

// Kiểm tra đăng nhập
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$is_admin = ($_SESSION["role"] === "admin");

// Thống kê SQL
$sql_status = "
    SELECT tinhtrang, COUNT(*) AS total
    FROM thietbi
    GROUP BY tinhtrang
";

$status_result = $conn->query($sql_status);

$total          = $conn->query("SELECT COUNT(*) AS t FROM thietbi")->fetch_assoc()['t'];
$total_tot      = $conn->query("SELECT COUNT(*) AS t FROM thietbi WHERE tinhtrang='Tốt'")->fetch_assoc()['t'];
$total_dang_sua = $conn->query("SELECT COUNT(*) AS t FROM thietbi WHERE tinhtrang='Đang sửa'")->fetch_assoc()['t'];
$total_hong     = $conn->query("SELECT COUNT(*) AS t FROM thietbi WHERE tinhtrang='Hỏng'")->fetch_assoc()['t'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thống kê thiết bị</title>
    <link rel="stylesheet" href="style.css">

    <style>

        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 20px;
        }

        .stat-box {
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            color: white;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.12);
            transition: 0.25s;
        }

        .stat-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.2);
        }

        .stat-box h3 {
            font-size: 18px;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .stat-box .num {
            font-size: 34px;
            margin-top: 6px;
        }

        .blue   { background:#007bff; }
        .green  { background:#28a745; }
        .yellow { background:#ffc107; color:#000; }
        .red    { background:#dc3545; }

        /* Bảng chi tiết */
        table {
            margin-top: 20px;
            width: 100%;
            border-radius: 10px;
            overflow: hidden;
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
        <li><a class="active" href="stats.php"> Thống kê</a></li>
        <li><a href="settings.php"> Cài đặt</a></li>

        <?php if ($is_admin): ?>
            <li><a href="users.php"> Quản lý tài khoản</a></li>
        <?php endif; ?>

        <li><a href="logout.php"> Đăng xuất</a></li>
    </ul>
</div>

<!-- CONTENT -->
<div class="content">
    <h2> Thống kê thiết bị</h2>

    <div class="stats-container">

        <div class="stat-box blue">
            <h3>Tổng thiết bị</h3>
            <p class="num"><?= $total ?></p>
        </div>

        <div class="stat-box green">
            <h3>Thiết bị tốt</h3>
            <p class="num"><?= $total_tot ?></p>
        </div>

        <div class="stat-box yellow">
            <h3>Đang sửa</h3>
            <p class="num"><?= $total_dang_sua ?></p>
        </div>

        <div class="stat-box red">
            <h3>Hỏng</h3>
            <p class="num"><?= $total_hong ?></p>
        </div>

    </div>

    <h3 style="margin-top: 30px;"> Chi tiết theo tình trạng</h3>

    <table>
        <tr>
            <th>Tình trạng</th>
            <th>Số lượng</th>
        </tr>

        <?php while ($row = $status_result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['tinhtrang']) ?></td>
                <td><?= $row['total'] ?></td>
            </tr>
        <?php endwhile; ?>

    </table>

</div>

</body>
</html>
