<?php
include 'db.php';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=danhsach_thietbi.xls");

echo "ID\tTên\tLoại\tSố lượng\tTình trạng\tNgười sửa\n";

$result = $conn->query("SELECT * FROM thietbi");
while ($row = $result->fetch_assoc()) {
    echo $row['id'] . "\t" .
         $row['ten'] . "\t" .
         $row['loai'] . "\t" .
         $row['soluong'] . "\t" .
         $row['tinhtrang'] . "\t" .
         $row['nguoisua'] . "\n";
}
?>
