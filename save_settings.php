<?php
session_start();
include 'db.php';

function saveSetting($name, $value) {
    global $conn;
    $stmt = $conn->prepare("REPLACE INTO settings (name, value) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $value);
    $stmt->execute();
    $stmt->close();

    $_SESSION[$name] = $value; // cập nhật session luôn
}

saveSetting("sidebar", isset($_POST["sidebar"]) ? "1" : "0");
saveSetting("show_nguoisua", isset($_POST["show_nguoisua"]) ? "1" : "0");
saveSetting("system_name", $_POST["system_name"]);
saveSetting("admin_name", $_POST["admin_name"]);

header("Location: settings.php?success=1");
exit;
