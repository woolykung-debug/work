<?php
include 'db_connect.php';

$barcode = $_POST['barcode'];
$name = $_POST['name'];
$price = $_POST['price'];
$unit = $_POST['unit'];

// 1. เช็คก่อนว่า Barcode ซ้ำไหม (ห้ามซ้ำ)
$check = $conn->query("SELECT * FROM products WHERE barcode = '$barcode'");
if($check->num_rows > 0) {
    echo json_encode(['status'=>'error', 'msg'=>'รหัสสินค้า/SKU นี้มีอยู่แล้วในระบบ']);
    exit;
}

// 2. บันทึกสินค้าใหม่ (จำนวนเริ่มที่ 0)
$sql = "INSERT INTO products (barcode, name, price_sell, unit, quantity) VALUES ('$barcode', '$name', '$price', '$unit', 0)";

if($conn->query($sql)) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error', 'msg'=>'บันทึกไม่สำเร็จ: ' . $conn->error]);
}
?>