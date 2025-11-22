<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Thiếu ID");
}

$id = intval($_GET['id']);
$conn->query("DELETE FROM thietbi WHERE id=$id");

header("Location: index.php");
exit;
?>
