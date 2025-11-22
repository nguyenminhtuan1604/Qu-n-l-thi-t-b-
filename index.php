<?php
session_start();
include 'db.php';

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION["role"];

// Lấy settings
$settingData = $conn->query("SELECT * FROM settings");
while ($st = $settingData->fetch_assoc()) {
    $_SESSION[$st["name"]] = $st["value"];
}

$show_sidebar = true;
$show_nguoisua = isset($_SESSION["show_nguoisua"]) ? $_SESSION["show_nguoisua"] == "1" : true;

// Tìm kiếm
$search = "";
if (isset($_GET['search'])) {
    $search = $conn->real_escape_string($_GET['search']);

    $sql = "SELECT * FROM thietbi
            WHERE ten LIKE '%$search%'
            OR loai LIKE '%$search%'
            OR tinhtrang LIKE '%$search%'
            OR nguoisua LIKE '%$search%'
            ORDER BY id ASC";
} else {
    $sql = "SELECT * FROM thietbi ORDER BY id ASC";
}

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Quản lý thiết bị</title>
<link rel="stylesheet" href="style.css">

<style>

.search-box {
    margin-bottom: 20px;
    display: flex;
    gap: 12px;
}

.search-box input {
    flex: 1;
    padding: 12px 14px;
    border-radius: 10px;
    border: 1px solid var(--border);
    background: #fff;
}

.search-box button {
    padding: 12px 16px;
}

.content h2 {
    font-size: 28px;
    font-weight: bold;
    margin-bottom: 18px;
}

.table-wrapper {
    background: var(--card-bg);
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}

table th {
    background: #eef2ff;
    color: var(--text);
    font-size: 15px;
}

table tr:hover {
    background: #f1f5ff;
}

td .btn {
    margin-right: 4px;
}

.sidebar {
    background: var(--sidebar-bg) !important;
}

.sidebar a {
    background: var(--sidebar-item) !important;
    color: var(--sidebar-text) !important;
}

.sidebar a:hover,
.sidebar a.active {
    background: var(--primary) !important;
    color: #fff !important;
}
</style>
</head>
<body>

<?php if ($show_sidebar): ?>
<div class="sidebar">
    <h2>Quản lý thiết bị</h2>
    <ul>
        <li><a class="active" href="index.php"> Danh sách</a></li>
        <li><a href="add.php"> Thêm thiết bị</a></li>
        <li><a href="stats.php"> Thống kê</a></li>

        <?php if ($role == "admin"): ?>
            <li><a href="users.php"> Tạo tài khoản</a></li>
        <?php endif; ?>

        <li><a href="settings.php"> Cài đặt</a></li>
        <li><a href="logout.php"> Đăng xuất</a></li>
    </ul>
</div>
<?php endif; ?>

<div class="content">

    <h2>Danh sách thiết bị</h2>

    <!-- Ô tìm kiếm -->
    <form class="search-box" method="GET">
        <input type="text" name="search" placeholder="Tìm theo tên, loại, tình trạng..."
               value="<?= htmlspecialchars($search) ?>">
        <button class="btn edit">Tìm</button>
        <a href="index.php" class="btn delete">Reset</a>
    </form>

    <a href="add.php" class="btn add" style="margin-bottom:15px; display:inline-block;">+ Thêm thiết bị</a>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>ID</th>
                <th>Tên thiết bị</th>
                <th>Loại</th>
                <th>Số lượng</th>
                <th>Tình trạng</th>

                <?php if ($show_nguoisua): ?>
                    <th>Người sửa</th>
                <?php endif; ?>

                <th width="170">Hành động</th>
            </tr>

            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['ten']) ?></td>
                <td><?= htmlspecialchars($row['loai']) ?></td>
                <td><?= $row['soluong'] ?></td>
                <td><?= htmlspecialchars($row['tinhtrang']) ?></td>

                <?php if ($show_nguoisua): ?>
                    <td><?= $row['nguoisua'] ?: "—" ?></td>
                <?php endif; ?>

                <td>
                    <a class="btn edit" href="edit.php?id=<?= $row['id'] ?>">Sửa</a>
                    <a class="btn delete"
                       href="delete.php?id=<?= $row['id'] ?>"
                       onclick="return confirm('Bạn chắc chắn muốn xóa?')">Xóa</a>
                </td>
            </tr>
            <?php endwhile; ?>

        </table>
    </div>

</div>
</body>
</html>
