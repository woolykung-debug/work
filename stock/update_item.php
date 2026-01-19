<?php
include 'db_connect.php';

if(isset($_POST['id'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $unit = $_POST['unit'];

    // อัปเดตข้อมูลสินค้า (ชื่อ, ราคา, หน่วยนับ)
    $sql = "UPDATE products SET name='$name', price_sell='$price', unit='$unit' WHERE id=$id";

    if($conn->query($sql) === TRUE) {
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>