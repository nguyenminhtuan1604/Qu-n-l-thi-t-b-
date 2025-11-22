<?php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID không hợp lệ");
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM thietbi WHERE id=$id";
$result = $conn->query($sql);
if ($result->num_rows == 0) die("Không tìm thấy thiết bị");

$data = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $ten = $_POST['ten'];
    $loai = $_POST['loai'];
    $soluong = intval($_POST['soluong']);
    $tinhtrang = $_POST['tinhtrang'];

    if ($tinhtrang == "Hỏng" || $tinhtrang == "Đang sửa") {
        $nguoisua = "'" . $conn->real_escape_string($_POST['nguoisua']) . "'";
    } else {
        $nguoisua = "NULL";
    }

    $update = "
        UPDATE thietbi SET
        ten='$ten', loai='$loai', soluong=$soluong,
        tinhtrang='$tinhtrang', nguoisua=$nguoisua
        WHERE id=$id
    ";

    $conn->query($update);
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Sửa thiết bị</title>
    <link rel="stylesheet" href="style.css">

    <script>
        function toggleBox() {
            let val = document.getElementById("tinhtrang").value;
            document.getElementById("fix-box").style.display =
                (val === "Hỏng" || val === "Đang sửa") ? "block" : "none";
        }
    </script>
</head>
<body>

<div class="sidebar">
    <h2>Quản lý thiết bị</h2>
    <ul>
        <li><a href="index.php"> Danh sách</a></li>
        <li><a href="add.php"> Thêm thiết bị</a></li>
        <li><a href="stats.php">Thống kê</a></li>
        <li><a href="#">Cài đặt</a></li>
    </ul>
</div>

<div class="content">
    <h2>Sửa thiết bị</h2>

    <form method="post">
        <label>Tên:</label>
        <input type="text" name="ten" value="<?= $data['ten'] ?>">

        <label>Loại:</label>
        <input type="text" name="loai" value="<?= $data['loai'] ?>">

        <label>Số lượng:</label>
        <input type="number" name="soluong" value="<?= $data['soluong'] ?>">

        <label>Tình trạng:</label>
        <select name="tinhtrang" id="tinhtrang" onchange="toggleBox()">
            <option <?= $data['tinhtrang']=="Tốt"?"selected":"" ?>>Tốt</option>
            <option <?= $data['tinhtrang']=="Đang sửa"?"selected":"" ?>>Đang sửa</option>
            <option <?= $data['tinhtrang']=="Hỏng"?"selected":"" ?>>Hỏng</option>
        </select>

        <div id="fix-box" style="display: <?= ($data['tinhtrang']=="Hỏng"||$data['tinhtrang']=="Đang sửa")?"block":"none" ?>;">
            <label>Người sửa:</label>
            <input name="nguoisua" value="<?= $data['nguoisua'] ?>">
        </div>

        <button class="btn add">Lưu</button>
        <a class="btn delete" href="index.php">Hủy</a>

    </form>
</div>

</body>
</html>
