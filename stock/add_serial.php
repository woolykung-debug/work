<?php
include 'db_connect.php'; // บรรทัดนี้สำคัญมาก ห้ามลืม!

if(isset($_POST['barcode']) && isset($_POST['serial'])){
    $barcode = $_POST['barcode'];
    $serial = $_POST['serial'];

    // เช็คว่า S/N ซ้ำไหม?
    $check = $conn->query("SELECT * FROM product_serials WHERE serial_number = '$serial'");
    if($check->num_rows > 0){
        echo "Error: เลข Serial นี้มีในระบบแล้ว"; 
        exit;
    }

    // บันทึก
    $sql = "INSERT INTO product_serials (product_barcode, serial_number, status) VALUES ('$barcode', '$serial', 'available')";
    
    if($conn->query($sql) === TRUE) {
        // นับจำนวนใหม่ แล้วไปอัปเดตหน้าหลัก
        $count = $conn->query("SELECT COUNT(*) as total FROM product_serials WHERE product_barcode = '$barcode' AND status = 'available'");
        $row = $count->fetch_assoc();
        $new_qty = $row['total'];
        
        $conn->query("UPDATE products SET quantity = $new_qty WHERE barcode = '$barcode'");
        echo "Success";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>