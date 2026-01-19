<?php
include 'db_connect.php';
$result = $conn->query("SELECT * FROM projects ORDER BY id DESC");
?>
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>ชื่องาน / Lot</th>
            <th class="text-center">ประเภท</th>
            <th class="text-center">จัดการ</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): 
            // เช็คประเภทเพื่อเปลี่ยนสี
            if($row['type'] == 'inbound') {
                $badge = '<span class="badge bg-success">🟢 รับของเข้า</span>';
                $btnColor = 'btn-outline-success';
            } else {
                $badge = '<span class="badge bg-danger">🔴 เบิกของออก</span>';
                $btnColor = 'btn-outline-danger';
            }
        ?>
        <tr>
            <td>
                <div class="fw-bold"><?php echo $row['project_name']; ?></div>
                <small class="text-muted"><?php echo date('d/m/Y H:i', strtotime($row['created_at'])); ?></small>
            </td>
            <td class="text-center"><?php echo $badge; ?></td>
            <td class="text-center">
                <button class="btn <?php echo $btnColor; ?> rounded-pill px-4" 
                        onclick="manageProject(<?php echo $row['id']; ?>, '<?php echo $row['project_name']; ?>', '<?php echo $row['type']; ?>')">
                    <i class="fas fa-qrcode me-2"></i> จัดการ
                </button>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>