<?php

require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// ฟังก์ชันอัปโหลดไฟล์
function uploadSlip($fileInput) {
    if (isset($_FILES[$fileInput]) && $_FILES[$fileInput]['error'] === 0) {
        $targetDir = "uploads/slips/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = time() . "_" . basename($_FILES[$fileInput]['name']);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES[$fileInput]['tmp_name'], $targetFile)) {
            return $targetFile; // ส่ง path กลับไปเก็บใน DB
        }
    }
    return null;
}

// เพิ่มข้อมูล
if (isset($_POST['add'])) {
    $child_id   = mysqli_real_escape_string($conn, $_POST['child_id']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date   = mysqli_real_escape_string($conn, $_POST['end_date']);
    $type       = mysqli_real_escape_string($conn, trim($_POST['type']));
    $status     = mysqli_real_escape_string($conn, $_POST['status']);

    $slipPath = uploadSlip('slip');

    $sql = "INSERT INTO payments (child_id, start_date, end_date, type, status, slip) 
            VALUES ('$child_id', '$start_date', '$end_date', '$type', '$status', " . 
            ($slipPath ? "'$slipPath'" : "NULL") . ")";
    
    if ($conn->query($sql) === TRUE) {
        $success = "บันทึกข้อมูลการชำระเงินเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// แก้ไขข้อมูล
if (isset($_POST['edit'])) {
    $payment_id = mysqli_real_escape_string($conn, $_POST['payment_id']);
    $child_id   = mysqli_real_escape_string($conn, $_POST['child_id']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $end_date   = mysqli_real_escape_string($conn, $_POST['end_date']);
    $type       = mysqli_real_escape_string($conn, trim($_POST['type']));
    $status     = mysqli_real_escape_string($conn, $_POST['status']);

    $slipPath = uploadSlip('slip');

    $sql = "UPDATE payments 
            SET child_id='$child_id', start_date='$start_date', end_date='$end_date',
                type='$type', status='$status'";

    if ($slipPath) {
        $sql .= ", slip='$slipPath'";
    }

    $sql .= " WHERE payment_id='$payment_id'";

    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ลบข้อมูล
if (isset($_GET['delete'])) {
    $payment_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM payments WHERE payment_id = '$payment_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ดึงข้อมูล
$payments = $conn->query("SELECT p.*, c.username as child_name 
                          FROM payments p 
                          LEFT JOIN children c ON p.child_id = c.child_id 
                          ORDER BY p.start_date DESC, p.payment_id DESC");
$children = $conn->query("SELECT child_id, username FROM children ORDER BY username");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการการชำระเงิน</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
        }
        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            padding: 12px 25px;
            display: block;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            color: white;
            border-left: 4px solid white;
        }
        .badge-จ่ายแล้ว { background: #28a745; }
        .badge-ค้างชำระ { background: #dc3545; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
     <!-- แถบด้านข้าง -->
        <div class="col-md-2 sidebar">
            <div class="text-center mb-4">
                <i class="bi bi-house-heart-fill" style="font-size: 50px;"></i>
                <h5 class="mt-2">ศูนย์พัฒนาเด็กเล็ก</h5>
                <small><?php echo $_SESSION['admin_username']; ?></small>
            </div>
            <hr style="border-color: rgba(255,255,255,0.3);">
            <a href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="manage_admin.php"><i class="bi bi-shield-lock"></i> จัดการ Admin</a>
            <a href="manage_parents.php"><i class="bi bi-people"></i> จัดการผู้ปกครอง</a>
            <a href="manage_teachers.php"><i class="bi bi-person-badge"></i> จัดการครู</a>
            <a href="manage_classrooms.php"><i class="bi bi-door-open"></i> จัดการห้องเรียน</a>
            <a href="manage_children.php"><i class="bi bi-emoji-smile"></i> จัดการเด็ก</a>
            <a href="manage_attendance.php"><i class="bi bi-calendar-check"></i> บันทึกการเข้าเรียน</a>
            <a href="manage_health.php"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</a>
            <a href="manage_payments.php" class="active"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</a>
            <hr style="border-color: rgba(255,255,255,0.3);">
            <a href="index.php"><i class="bi bi-house"></i> กลับหน้าแรก</a>
            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
        </div>

        <!-- แสดงตาราง -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</h2>

            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> บันทึกการชำระเงิน
            </button>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>ชื่อเด็ก</th>
                                    <th>วันเริ่มต้น</th>
                                    <th>วันสิ้นสุด</th>
                                    <th>จำนวนเงิน</th>
                                    <th>ค่าบริการ</th>
                                    <th>สถานะ</th>
                                    <th>สลิป</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $payments->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['child_name'] ?? '-'; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['start_date'])); ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($row['end_date'])); ?></td>
                                    <td><?php echo number_format($row['amount'], 2); ?> บาท</td>
                                    <td><?php echo $row['type']; ?></td>
                                    <td><span class="badge badge-<?php echo $row['status']; ?>"><?php echo $row['status']; ?></span></td>
                                    <td>
                                        <?php if ($row['slip']): ?>
                                            <a href="<?php echo $row['slip']; ?>" target="_blank" class="btn btn-sm btn-info">
                                                <i class="bi bi-file-earmark-image"></i> ดูสลิป
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">ไม่มี</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['payment_id']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <a href="?delete=<?php echo $row['payment_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

       <!-- Modal แก้ไข -->                           

                                <!-- Modal แก้ไข -->
                                <div class="modal fade" id="editModal<?php echo $row['payment_id']; ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">แก้ไขการชำระเงิน</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <input type="hidden" name="payment_id" value="<?php echo $row['payment_id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">เด็ก</label>
                                                        <select class="form-control" name="child_id" required>
                                                            <?php 
                                                            $children_edit = $conn->query("SELECT child_id, username FROM children ORDER BY username");
                                                            while ($ch = $children_edit->fetch_assoc()): ?>
                                                            <option value="<?php echo $ch['child_id']; ?>" <?php echo ($row['child_id'] == $ch['child_id']) ? 'selected' : ''; ?>>
                                                                <?php echo $ch['username']; ?>
                                                            </option>
                                                            <?php endwhile; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">วันเริ่มต้น</label>
                                                        <input type="date" class="form-control" name="start_date" value="<?php echo $row['start_date']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">วันสิ้นสุด</label>
                                                        <input type="date" class="form-control" name="end_date" value="<?php echo $row['end_date']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">ค่าบริการ</label>
                                                        <input type="text" class="form-control" name="type" value="<?php echo $row['type']; ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">สถานะ</label>
                                                        <select class="form-control" name="status" required>
                                                            <option value="จ่ายแล้ว" <?php echo ($row['status'] == 'จ่ายแล้ว') ? 'selected' : ''; ?>>จ่ายแล้ว</option>
                                                            <option value="ค้างชำระ" <?php echo ($row['status'] == 'ค้างชำระ') ? 'selected' : ''; ?>>ค้างชำระ</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">แนบสลิปใหม่ (ถ้ามี)</label>
                                                        <input type="file" class="form-control" name="slip" accept="image/*,.pdf">
                                                        <?php if ($row['slip']): ?>
                                                            <small>ไฟล์ปัจจุบัน: <a href="<?php echo $row['slip']; ?>" target="_blank">ดูสลิป</a></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                                                    <button type="submit" name="edit" class="btn btn-primary">บันทึก</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal เพิ่ม -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">บันทึกการชำระเงินใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">เด็ก</label>
                        <select class="form-control" name="child_id" required>
                            <option value="">-- เลือกเด็ก --</option>
                            <?php while ($ch = $children->fetch_assoc()): ?>
                            <option value="<?php echo $ch['child_id']; ?>"><?php echo $ch['username']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">วันเริ่มต้น</label>
                        <input type="date" class="form-control" name="start_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">วันสิ้นสุด</label>
                        <input type="date" class="form-control" name="end_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ค่าบริการ</label>
                        <input type="text" class="form-control" name="type" placeholder="เช่น 200,2000">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">สถานะ</label>
                        <select class="form-control" name="status" required>
                            <option value="">-- เลือกสถานะ --</option>
                            <option value="จ่ายแล้ว">จ่ายแล้ว</option>
                            <option value="ค้างชำระ">ค้างชำระ</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">แนบสลิป</label>
                        <input type="file" class="form-control" name="slip" accept="image/*,.pdf">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="add" class="btn btn-primary">บันทึก</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
