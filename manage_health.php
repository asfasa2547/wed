<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// เพิ่มข้อมูล
if (isset($_POST['add'])) {
    $child_id = mysqli_real_escape_string($conn, $_POST['child_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $height = mysqli_real_escape_string($conn, $_POST['height']);
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes']));
    
    $sql = "INSERT INTO health_records (child_id, date, weight, height, notes) VALUES ('$child_id', '$date', '$weight', '$height', '$notes')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "บันทึกข้อมูลสุขภาพเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// แก้ไขข้อมูล
if (isset($_POST['edit'])) {
    $record_id = mysqli_real_escape_string($conn, $_POST['record_id']);
    $child_id = mysqli_real_escape_string($conn, $_POST['child_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $weight = mysqli_real_escape_string($conn, $_POST['weight']);
    $height = mysqli_real_escape_string($conn, $_POST['height']);
    $notes = mysqli_real_escape_string($conn, trim($_POST['notes']));
    
    $sql = "UPDATE health_records SET child_id='$child_id', date='$date', weight='$weight', height='$height', notes='$notes' WHERE record_id='$record_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ลบข้อมูล
if (isset($_GET['delete'])) {
    $record_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM health_records WHERE record_id = '$record_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

$health_records = $conn->query("SELECT h.*, c.username as child_name FROM health_records h LEFT JOIN children c ON h.child_id = c.child_id ORDER BY h.date DESC, h.record_id DESC");
$children = $conn->query("SELECT child_id, username FROM children ORDER BY username");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกสุขภาพ</title>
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
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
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
                <a href="manage_health.php" class="active"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</a>
                <a href="manage_payments.php"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</a>
                <hr style="border-color: rgba(255,255,255,0.3);">
                <a href="index.php"><i class="bi bi-house"></i> กลับหน้าแรก</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </div>

            <div class="col-md-10 p-4">
                <h2 class="mb-4"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</h2>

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
                    <i class="bi bi-plus-circle"></i> บันทึกสุขภาพ
                </button>
    <!-- แสดงตาราง -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>รหัส</th>
                                        <th>ชื่อเด็ก</th>
                                        <th>วันที่</th>
                                        <th>น้ำหนัก (kg)</th>
                                        <th>ส่วนสูง (cm)</th>
                                        <th>หมายเหตุ</th>
                                        <th>จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $health_records->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['record_id']; ?></td>
                                        <td><?php echo $row['child_name'] ?? '-'; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['date'])); ?></td>
                                        <td><?php echo $row['weight']; ?></td>
                                        <td><?php echo $row['height']; ?></td>
                                        <td><?php echo $row['notes']; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['record_id']; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="?delete=<?php echo $row['record_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal แก้ไข -->
                                    <div class="modal fade" id="editModal<?php echo $row['record_id']; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">แก้ไขบันทึกสุขภาพ</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="record_id" value="<?php echo $row['record_id']; ?>">
                                                        <div class="mb-3">
                                                            <label class="form-label">เด็ก</label>
                                                            <select class="form-control" name="child_id" required>
                                                                <?php 
                                                                $children_edit = $conn->query("SELECT child_id, username FROM children ORDER BY username");
                                                                while ($ch = $children_edit->fetch_assoc()): 
                                                                ?>
                                                                <option value="<?php echo $ch['child_id']; ?>" <?php echo ($row['child_id'] == $ch['child_id']) ? 'selected' : ''; ?>>
                                                                    <?php echo $ch['username']; ?>
                                                                </option>
                                                                <?php endwhile; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">วันที่</label>
                                                            <input type="date" class="form-control" name="date" value="<?php echo $row['date']; ?>" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">น้ำหนัก (kg)</label>
                                                            <input type="number" step="0.01" class="form-control" name="weight" value="<?php echo $row['weight']; ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">ส่วนสูง (cm)</label>
                                                            <input type="number" step="0.01" class="form-control" name="height" value="<?php echo $row['height']; ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">หมายเหตุ</label>
                                                            <textarea class="form-control" name="notes" rows="3"><?php echo $row['notes']; ?></textarea>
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

    <!-- Modal เพิ่มข้อมูล -->
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">บันทึกสุขภาพใหม่</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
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
                            <label class="form-label">วันที่</label>
                            <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">น้ำหนัก (kg)</label>
                            <input type="number" step="0.01" class="form-control" name="weight" placeholder="เช่น 15.5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ส่วนสูง (cm)</label>
                            <input type="number" step="0.01" class="form-control" name="height" placeholder="เช่น 95.5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">หมายเหตุ</label>
                            <textarea class="form-control" name="notes" rows="3" placeholder="บันทึกเพิ่มเติม..."></textarea>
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