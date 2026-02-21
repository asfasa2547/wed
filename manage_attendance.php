<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$success = '';
$error = '';

// บันทึกการเข้าเรียนหลายคน
if (isset($_POST['add_multiple'])) {
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $attendances = $_POST['attendance'] ?? [];
    
    if (empty($attendances)) {
        $error = "กรุณาเลือกสถานะการเข้าเรียนอย่างน้อย 1 คน";
    } else {
        $success_count = 0;
        foreach ($attendances as $child_id => $status) {
            $child_id = mysqli_real_escape_string($conn, $child_id);
            $status = mysqli_real_escape_string($conn, $status);
            
            // ตรวจสอบว่ามีการบันทึกวันนี้แล้วหรือยัง
            $check = $conn->query("SELECT * FROM attendance WHERE child_id='$child_id' AND date='$date'");
            if ($check->num_rows > 0) {
                // ถ้ามีแล้วให้ UPDATE
                $conn->query("UPDATE attendance SET status='$status' WHERE child_id='$child_id' AND date='$date'");
            } else {
                // ถ้ายังไม่มีให้ INSERT
                $conn->query("INSERT INTO attendance (child_id, date, status) VALUES ('$child_id', '$date', '$status')");
            }
            $success_count++;
        }
        $success = "บันทึกการเข้าเรียนสำเร็จ $success_count คน";
    }
}

// แก้ไขข้อมูล
if (isset($_POST['edit'])) {
    $attendance_id = mysqli_real_escape_string($conn, $_POST['attendance_id']);
    $child_id = mysqli_real_escape_string($conn, $_POST['child_id']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $sql = "UPDATE attendance SET child_id='$child_id', date='$date', status='$status' WHERE attendance_id='$attendance_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ลบข้อมูล
if (isset($_GET['delete'])) {
    $attendance_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM attendance WHERE attendance_id = '$attendance_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ดึงข้อมูลการเข้าเรียน
$attendances = $conn->query("SELECT a.*, c.username as child_name FROM attendance a LEFT JOIN children c ON a.child_id = c.child_id ORDER BY a.date DESC, a.attendance_id DESC");

// ดึงรายชื่อเด็กทั้งหมด
$children = $conn->query("SELECT c.*, cl.name as classroom_name, t.name as teacher_name FROM children c LEFT JOIN classrooms cl ON c.classroom_id = cl.classroom_id LEFT JOIN teachers t ON c.teacher_id = t.teacher_id ORDER BY c.username");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>บันทึกการเข้าเรียน</title>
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
        .badge-มา { background: #28a745; }
        .badge-ขาด { background: #dc3545; }
        .badge-สาย { background: #ffc107; color: #000; }
        .badge-ลา { background: #17a2b8; }
        .student-row:hover { background-color: #f8f9ff; }
        .status-radio { transform: scale(1.2); margin: 0 5px; }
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
                <a href="manage_attendance.php" class="active"><i class="bi bi-calendar-check"></i> บันทึกการเข้าเรียน</a>
                <a href="manage_health.php"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</a>
                <a href="manage_payments.php"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</a>
                <hr style="border-color: rgba(255,255,255,0.3);">
                <a href="index.php"><i class="bi bi-house"></i> กลับหน้าแรก</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </div>

            <div class="col-md-10 p-4">
                <h2 class="mb-4"><i class="bi bi-calendar-check"></i> บันทึกการเข้าเรียน</h2>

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

                <!-- ฟอร์มบันทึกการเข้าเรียน -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-clipboard-check"></i> บันทึกการเข้าเรียนประจำวัน</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="row mb-3">
                                <div class="col-md-3">
                                    <label class="form-label"><i class="bi bi-calendar-event"></i> เลือกวันที่</label>
                                    <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-9 d-flex align-items-end">
                                    <button type="submit" name="add_multiple" class="btn btn-success">
                                        <i class="bi bi-save"></i> บันทึกการเข้าเรียน
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-bordered table-hover">
                                    <thead class="table-light">
                                        <tr class="text-center">
                                            <th width="5%">ลำดับ</th>
                                            <th width="25%">ชื่อ-นามสกุล</th>
                                            <th width="15%">ห้องเรียน</th>
                                            <th width="15%">ครูประจำชั้น</th>
                                            <th width="40%">สถานะการเข้าเรียน</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $no = 1;
                                        while ($child = $children->fetch_assoc()): 
                                        ?>
                                        <tr class="student-row">
                                            <td class="text-center"><?php echo $no++; ?></td>
                                            <td>
                                                <i class="bi bi-person-circle text-primary"></i>
                                                <strong><?php echo $child['username']; ?></strong>
                                            </td>
                                            <td><?php echo $child['classroom_name'] ?? '-'; ?></td>
                                            <td><?php echo $child['teacher_name'] ?? '-'; ?></td>
                                            <td class="text-center">
                                                <div class="btn-group" role="group">
                                                    <input type="radio" class="btn-check" name="attendance[<?php echo $child['child_id']; ?>]" value="มา" id="มา<?php echo $child['child_id']; ?>" checked>
                                                    <label class="btn btn-outline-success" for="มา<?php echo $child['child_id']; ?>">
                                                        <i class="bi bi-check-circle"></i> มา
                                                    </label>

                                                    <input type="radio" class="btn-check" name="attendance[<?php echo $child['child_id']; ?>]" value="ขาด" id="ขาด<?php echo $child['child_id']; ?>">
                                                    <label class="btn btn-outline-danger" for="ขาด<?php echo $child['child_id']; ?>">
                                                        <i class="bi bi-x-circle"></i> ขาด
                                                    </label>

                                                    <input type="radio" class="btn-check" name="attendance[<?php echo $child['child_id']; ?>]" value="สาย" id="สาย<?php echo $child['child_id']; ?>">
                                                    <label class="btn btn-outline-warning" for="สาย<?php echo $child['child_id']; ?>">
                                                        <i class="bi bi-clock"></i> สาย
                                                    </label>

                                                    <input type="radio" class="btn-check" name="attendance[<?php echo $child['child_id']; ?>]" value="ลา" id="ลา<?php echo $child['child_id']; ?>">
                                                    <label class="btn btn-outline-info" for="ลา<?php echo $child['child_id']; ?>">
                                                        <i class="bi bi-envelope"></i> ลา
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- ประวัติการเข้าเรียน -->
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> ประวัติการเข้าเรียน</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <!-- <th>รหัส</th> -->
                                        <th>ชื่อเด็ก</th>
                                        <th>วันที่</th>
                                        <th>สถานะ</th>
                                        <th>จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $attendances->fetch_assoc()): ?>
                                    <tr>
                                        <!-- <td><?php echo $row['attendance_id']; ?></td> -->
                                        <td><?php echo $row['child_name'] ?? '-'; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['date'])); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo $row['status']; ?>">
                                                <?php echo $row['status']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['attendance_id']; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="?delete=<?php echo $row['attendance_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal แก้ไข -->
                                    <div class="modal fade" id="editModal<?php echo $row['attendance_id']; ?>">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">แก้ไขการเข้าเรียน</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="attendance_id" value="<?php echo $row['attendance_id']; ?>">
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
                                                            <label class="form-label">สถานะ</label>
                                                            <select class="form-control" name="status" required>
                                                                <option value="มา" <?php echo ($row['status'] == 'มา') ? 'selected' : ''; ?>>มา</option>
                                                                <option value="ขาด" <?php echo ($row['status'] == 'ขาด') ? 'selected' : ''; ?>>ขาด</option>
                                                                <option value="สาย" <?php echo ($row['status'] == 'สาย') ? 'selected' : ''; ?>>สาย</option>
                                                                <option value="ลา" <?php echo ($row['status'] == 'ลา') ? 'selected' : ''; ?>>ลา</option>
                                                            </select>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>