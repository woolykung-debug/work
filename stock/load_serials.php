<?php
include 'db_connect.php';

if(isset($_GET['barcode'])) {
    $barcode = $_GET['barcode'];
    
    // ดึง S/N พร้อมชื่อโปรเจค (ถ้ามี)
    $sql = "SELECT s.*, p.project_name 
            FROM product_serials s 
            LEFT JOIN projects p ON s.project_id = p.id 
            WHERE s.product_barcode = '$barcode' 
            ORDER BY s.id DESC";
            
    $result = $conn->query($sql);

    // ดึงรายชื่อโปรเจคทั้งหมด มารอไว้ในตัวแปร PHP (เพื่อเอาไปสร้าง Dropdown)
    $proj_query = $conn->query("SELECT * FROM projects WHERE status='Open'");
    $projects_options = "";
    while($proj = $proj_query->fetch_assoc()){
        $projects_options .= "<option value='{$proj['id']}'>{$proj['project_name']}</option>";
    }

    if($result->num_rows > 0){
        echo '<table class="table table-bordered table-sm align-middle">';
        echo '<thead class="table-light">
                <tr>
                    <th>Serial Number</th>
                    <th class="text-center">สถานะปัจจุบัน</th>
                    <th class="text-center">ย้ายไปโปรเจค</th>
                </tr>
              </thead>';
        echo '<tbody>';
        
        while($row = $result->fetch_assoc()){
            $sn = $row['serial_number'];
            $status = $row['status'];
            
            echo "<tr>";
            echo "<td class='fw-bold'>{$sn}</td>";
            
            // 1. แสดงสถานะ
            if($status == 'available') {
                echo "<td class='text-center'><span class='badge bg-success'>ว่าง / อยู่ในคลัง</span></td>";
                
                // 2. ถ้าว่าง -> แสดง Dropdown ให้เลือกโปรเจค
                echo "<td class='text-center'>
                        <div class='input-group input-group-sm'>
                            <select class='form-select' id='sel_$sn'>
                                <option value=''>- เลือกโปรเจค -</option>
                                $projects_options
                            </select>
                            <button class='btn btn-primary' onclick='moveToProject(\"$sn\")'>
                                <i class='fas fa-share'></i> ย้าย
                            </button>
                        </div>
                      </td>";
            } else {
                // ถ้าไม่ว่าง -> บอกว่าอยู่ที่ไหน
                echo "<td class='text-center'><span class='badge bg-secondary'>อยู่ที่: {$row['project_name']}</span></td>";
                echo "<td class='text-center text-muted'><small>ย้ายแล้ว</small></td>";
            }
            echo "</tr>";
        }
        echo '</tbody></table>';
    } else {
        echo '<div class="alert alert-warning text-center">ไม่พบข้อมูล S/N</div>';
    }
}
?>

<script>
function moveToProject(sn) {
    let projectId = $('#sel_' + sn).val();
    
    if(projectId == "") {
        alert("กรุณาเลือกโปรเจคปลายทางก่อนครับ");
        return;
    }
    
    if(!confirm("ยืนยันย้าย S/N: " + sn + " ไปยังโปรเจคนี้?")) return;

    $.post("api_move_item.php", { sn: sn, project_id: projectId }, function(res){
        let data = JSON.parse(res);
        if(data.status == 'success') {
            // รีโหลดหน้านี้ใหม่ (เฉพาะส่วน Modal)
            let currentBarcode = $('#serialProductBarcode').val(); 
            loadSerials(currentBarcode); 
            // รีโหลดตารางหลักด้วย (เพื่อตัดยอดคงเหลือ)
            loadTable();
        } else {
            alert("Error: " + data.msg);
        }
    });
}
</script>