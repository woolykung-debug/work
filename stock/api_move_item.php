<?php
include 'db_connect.php';

$sn = $_POST['sn'];
$pid = $_POST['project_id'];

// 1. อัปเดตตาราง S/N: ใส่ project_id และเปลี่ยนสถานะเป็น sold (ขาย/ออกไปแล้ว)
$sql = "UPDATE product_serials SET project_id = $pid, status = 'sold' WHERE serial_number = '$sn'";

if($conn->query($sql)) {
    // 2. ดึง barcode ของสินค้านี้มา เพื่อไปตัดสต็อกรวม
    $get_barcode = $conn->query("SELECT product_barcode FROM product_serials WHERE serial_number = '$sn'")->fetch_assoc();
    $barcode = $get_barcode['product_barcode'];

    // 3. ตัดจำนวนคงเหลือในตาราง products (-1)
    $conn->query("UPDATE products SET quantity = quantity - 1 WHERE barcode = '$barcode'");

    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error', 'msg'=>$conn->error]);
}
?>