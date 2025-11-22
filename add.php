<?php
session_start();
include 'db.php';

// Nếu chưa đăng nhập -> chuyển về login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$is_admin = ($_SESSION["role"] === "admin");
$error = "";

// Xử lý POST thêm thiết bị
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $ten        = trim($_POST['ten']);
    $loai       = trim($_POST['loai']);
    $soluong    = intval($_POST['soluong']);
    $tinhtrang  = trim($_POST['tinhtrang']);

    if ($tinhtrang === "Hỏng" || $tinhtrang === "Đang sửa") {
        $nguoisua = trim($_POST['nguoisua']);
        if ($nguoisua == "") {
            $error = "Vui lòng nhập tên người mang đi sửa.";
        }
    } else {
        $nguoisua = null;
    }

    if ($ten == "" || $loai == "" || $soluong <= 0) {
        $error = "Vui lòng nhập đầy đủ thông tin và số lượng > 0.";
    }

    if ($error == "") {
        if ($nguoisua === null) {
            $stmt = $conn->prepare("
                INSERT INTO thietbi (ten, loai, soluong, tinhtrang, nguoisua)
                VALUES (?, ?, ?, ?, NULL)
            ");
            $stmt->bind_param("ssis", $ten, $loai, $soluong, $tinhtrang);
        } else {
            $stmt = $conn->prepare("
                INSERT INTO thietbi (ten, loai, soluong, tinhtrang, nguoisua)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->bind_param("ssiss", $ten, $loai, $soluong, $tinhtrang, $nguoisua);
        }

        if ($stmt->execute()) {
            // Thành công -> chuyển về danh sách (có thể thêm ?added=1 nếu muốn)
            header("Location: index.php");
            exit;
        } else {
            $error = "Lỗi SQL: " . $stmt->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title> Thêm thiết bị — Quản lý thiết bị</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .content {
            margin-left: var(--sidebar-width);
            padding: 36px 48px;
            min-height: 100vh;
        }

        .page-head {
            display:flex;
            align-items:center;
            gap:14px;
            margin-bottom: 18px;
        }
        .page-head h2 {
            font-size:28px;
            letter-spacing: .2px;
        }

        .form-wrapper {
            display:flex;
            gap: 30px;
            align-items:flex-start;
        }

        /* Card chứa form */
        .form-card {
            background: var(--card-bg);
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(17,24,39,0.06);
            width: 680px;
            max-width: calc(100% - 60px);
        }

        /* Bên cạnh card: chú thích / help */
        .help-panel {
            width: 320px;
            max-width: 30%;
            min-width: 220px;
            background: transparent;
        }

        .help-card {
            background: var(--card-bg);
            padding: 18px;
            border-radius: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 6px 18px rgba(17,24,39,0.04);
        }

        .help-card h4 {
            margin-bottom:10px;
            color: var(--primary);
        }

        .form-card label {
            font-weight:600;
            margin-top: 12px;
            display:block;
        }
        .form-card input[type="text"],
        .form-card input[type="number"],
        .form-card select {
            width:100%;
            padding:12px 14px;
            margin-top:8px;
            border-radius:10px;
            border:1px solid var(--border);
            background:#fbfdff;
            font-size:14px;
        }

        .form-actions {
            margin-top:18px;
            display:flex;
            gap:12px;
            align-items:center;
        }

        .btn.primary {
            background: var(--primary);
            color: #fff;
            padding:10px 18px;
            border-radius:10px;
            border:none;
            cursor:pointer;
            box-shadow: 0 6px 16px rgba(79,70,229,0.12);
        }
        .btn.ghost {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text);
            padding:10px 14px;
            border-radius:10px;
            cursor:pointer;
        }

        .error {
            margin-bottom:12px;
            padding:10px 14px;
            border-radius:10px;
            background:#fff1f2;
            color:#7f1d1d;
            border:1px solid #fecaca;
        }

        @media (max-width: 1000px) {
            .form-wrapper { flex-direction: column; }
            .help-panel { order: 2; width:100%; }
            .form-card { width:100%; }
        }
    </style>

    <script>
        function toggleNguoiSua() {
            const val = document.getElementById('tinhtrang').value;
            const box = document.getElementById('fix-box');
            if (val === 'Hỏng' || val === 'Đang sửa') {
                box.style.display = 'block';
            } else {
                box.style.display = 'none';
            }
        }

        window.addEventListener('DOMContentLoaded', function(){
            const sel = document.getElementById('tinhtrang');
            if (sel) toggleNguoiSua();
        });
    </script>

</head>
<body>

<div class="sidebar">
    <h2>Quản lý thiết bị</h2>
    <ul>
        <li><a href="index.php"> Danh sách</a></li>
        <li><a class="active" href="add.php">Thêm thiết bị</a></li>
        <li><a href="stats.php"> Thống kê</a></li>
        <li><a href="settings.php"> Cài đặt</a></li>

        <?php if ($is_admin): ?>
            <li><a href="users.php"> Quản lý tài khoản</a></li>
        <?php endif; ?>

        <li><a href="logout.php">Đăng xuất</a></li>
    </ul>
</div>

<!-- MAIN CONTENT -->
<div class="content">

    <div class="page-head">
        <span style="font-size:34px;color:var(--primary)"></span>
        <h2>Thêm thiết bị</h2>
    </div>

    <div class="form-wrapper">

        <!-- FORM CARD -->
        <div class="form-card">
            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <label for="ten">Tên thiết bị</label>
                <input id="ten" name="ten" type="text" placeholder="VD: Máy in Epson L3110" required>

                <label for="loai">Loại</label>
                <input id="loai" name="loai" type="text" placeholder="VD: Máy in, Laptop, Chuột" required>

                <label for="soluong">Số lượng</label>
                <input id="soluong" name="soluong" type="number" min="1" value="1" required>

                <label for="tinhtrang">Tình trạng</label>
                <select id="tinhtrang" name="tinhtrang" onchange="toggleNguoiSua()">
                    <option value="Tốt">Tốt</option>
                    <option value="Đang sửa">Đang sửa</option>
                    <option value="Hỏng">Hỏng</option>
                </select>

                <div id="fix-box" style="display:none;">
                    <label for="nguoisua">Người mang đi sửa</label>
                    <input id="nguoisua" name="nguoisua" type="text" placeholder="Tên / số điện thoại người mang đi sửa">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn primary">Lưu thiết bị</button>
                    <a href="index.php" class="btn ghost">Quay lại</a>
                </div>
            </form>
        </div>

        <!-- HELP PANEL -->
        <div class="help-panel">
            <div class="help-card">
                <h4>Gợi ý khi thêm thiết bị</h4>
                <ul style="margin-left:16px; margin-top:8px; line-height:1.6;">
                    <li>Nhập tên, loại rõ ràng giúp tìm kiếm dễ hơn.</li>
                    <li>Nếu thiết bị <strong>Hỏng</strong> hoặc <strong>Đang sửa</strong>, hãy nhập người mang đi sửa để dễ theo dõi.</li>
                    <li>Số lượng mặc định là 1 — nếu nhiều hãy chỉnh phù hợp.</li>
                </ul>
            </div>

            <div style="height:14px"></div>

            <div class="help-card" style="text-align:center;">
                <strong>Shortcuts</strong>
                <p style="margin-top:8px;color:var(--muted)">Bạn có thể dùng phím Tab để chuyển giữa các ô nhanh hơn.</p>
            </div>
        </div>

    </div>

</div>

</body>
</html>
