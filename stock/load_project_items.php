<?php
include 'db_connect.php';
$pid = $_GET['pid'];
$sql = "SELECT s.*, p.name as product_name 
        FROM product_serials s 
        JOIN products p ON s.product_barcode = p.barcode 
        WHERE s.project_id = $pid ORDER BY s.id DESC";
$result = $conn->query($sql);
?>
<table class="table table-sm">
    <thead>
        <tr>
            <th>สินค้า</th>
            <th>S/N</th>
            <th class="text-end">เวลาที่เบิก</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['product_name']; ?></td>
            <td class="text-primary fw-bold"><?php echo $row['serial_number']; ?></td>
            <td class="text-end text-muted small"><?php echo date('H:i', strtotime($row['date_added'])); ?></td> </tr>
        <?php endwhile; ?>
    </tbody>
</table>