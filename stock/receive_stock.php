<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>รับสินค้าเข้า - ProStock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f1f5f9; }
        .sidebar { background: #1e293b; min-height: 100vh; width: 260px; position: fixed; top: 0; left: 0; padding-top: 20px; }
        .nav-link { color: #94a3b8; padding: 12px 25px; }
        .nav-link:hover, .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); }
        .main-content { margin-left: 260px; padding: 30px; }
        .card-box { background: #fff; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: none; }
    </style>
<head>
<body>

<div class="sidebar">
    <h4 class="text-white text-center fw-bold mb-4">PROSTOCK</h4>
    <nav class="nav flex-column">
        <a class="nav-link" href="index.php"><i class="fas fa-clipboard-list me-2"></i> โปรเจกต์งาน</a>
        <a class="nav-link active" href="receive_stock.php"><i class="fas fa-truck-loading me-2"></i> รับสินค้าเข้า</a>
        <a class="nav-link" href="products.php"><i class="fas fa-box me-2"></i> คลังสินค้ารวม</a>
    </nav>
</div>

<div class="main-content">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card-box p-4">
                <h4 class="fw-bold text-success mb-4"><i class="fas fa-plus-circle me-2"></i>รับสินค้าเข้าสต็อก (Stock In)</h4>
                
                <div class="mb-4">
                    <label class="form-label fw-bold">เลือกสินค้าที่จะรับเข้า</label>
                    <select id="productSelect" class="form-select form-select-lg">
                        <option value="">-- กรุณาเลือกสินค้า --</option>
                        <?php
                        $products = $conn->query("SELECT * FROM products ORDER BY name ASC");
                        while($p = $products->fetch_assoc()){
                            echo "<option value='{$p['barcode']}'>{$p['name']} (SKU: {$p['barcode']})</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="card bg-light border-0 p-3 mb-3">
                    <label class="form-label text-muted small">สแกน Serial Number สินค้าชิ้นนี้</label>
                    <div class="input-group input-group-lg">
                        <input type="text" id="scanInput" class="form-control" placeholder="ยิง S/N ที่นี่..." disabled>
                        <button class="btn btn-success px-4" id="btnSave" disabled>บันทึก</button>
                    <div>
                    <div id="msg" class="mt-2 fw-bold"></div>
                </div>

                <h6 class="text-muted mt-4">รายการที่รับเข้าล่าสุด (Session นี้)</h6>
                <ul id="recentList" class="list-group list-group-flush"></ul>
            <div>
        </div>
    <div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    // ถ้าเลือกสินค้าแล้ว ถึงจะให้พิมพ์ S/N ได้
    $('#productSelect').change(function(){
        if($(this).val() != "") {
            $('#scanInput').prop('disabled', false).focus();
            $('#btnSave').prop('disabled', false);
        } else {
            $('#scanInput').prop('disabled', true);
            $('#btnSave').prop('disabled', true);
        }
    });

    // เวลายิง S/N
    $('#scanInput').keypress(function(e){
        if(e.which == 13 && $(this).val() != ""){
            saveStock();
        }
    });

    function saveStock() {
        let barcode = $('#productSelect').val();
        let sn = $('#scanInput').val();
        let productName = $("#productSelect option:selected").text();

        $.post("api_receive.php", { barcode: barcode, sn: sn }, function(res){
            let data = JSON.parse(res);
            
            if(data.status == 'success') {
                // แสดงผลว่าสำเร็จ
                $('#msg').html('<span class="text-success"><i class="fas fa-check-circle"></i> บันทึก ' + sn + ' แล้ว</span>');
                
                // เพิ่มลงลิสต์ด้านล่าง
                $('#recentList').prepend('<li class="list-group-item d-flex justify-content-between align-items-center">' + 
                    '<span>' + productName + ' <small class="text-muted">S/N: ' + sn + '</small></span>' +
                    '<span class="badge bg-success">เข้าคลังแล้ว</span></li>');
                
                $('#scanInput').val("").focus(); // เคลียร์ช่องรอรับตัวต่อไป
            } else {
                $('#msg').html('<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' + data.msg + '</span>');
                $('#scanInput').select(); // ไฮไลท์คำผิด
            }
        });
    }
</script>
<body>
<html>