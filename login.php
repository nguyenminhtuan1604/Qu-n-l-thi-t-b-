<?php
session_start();
include 'db.php';

// Nếu đã đăng nhập -> đưa về trang chính
if (isset($_SESSION["user_id"])) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $user = trim($_POST["username"]);
    $pass = trim($_POST["password"]);

    // Chuẩn bị truy vấn an toàn
    $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $result = $stmt->get_result();

    // Kiểm tra tài khoản
    if ($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        if ($pass === $row["password"]) {

            // Lưu session
            $_SESSION["user_id"] = $row["id"];
            $_SESSION["username"] = $row["username"];
            $_SESSION["role"] = $row["role"];

            header("Location: index.php");
            exit;

        } else {
            $error = "Sai mật khẩu!";
        }

    } else {
        $error = "Tài khoản không tồn tại!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

<div class="login-box login-card">
    <h2>Đăng nhập</h2>

    <?php if ($error): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Tài khoản</label>
        <input type="text" name="username" required>

        <label>Mật khẩu</label>
        <input type="password" name="password" required>

        <button class="btn add" style="width:100%">Đăng nhập</button>
    </form>
</div>

</body>
</html>
