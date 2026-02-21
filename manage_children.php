<?php
require_once 'config.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// ตรวจสอบและเพิ่มคอลัมน์ teacher_id ถ้ายังไม่มี
$check_column = $conn->query("SHOW COLUMNS FROM children LIKE 'teacher_id'");
if ($check_column->num_rows == 0) {
    $conn->query("ALTER TABLE children ADD COLUMN teacher_id INT NULL AFTER classroom_id");
    $conn->query("ALTER TABLE children ADD FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE SET NULL");
}

$success = '';
$error = '';

// เพิ่มข้อมูล
if (isset($_POST['add'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $parent_id = mysqli_real_escape_string($conn, $_POST['parent_id']);
    $classroom_id = mysqli_real_escape_string($conn, $_POST['classroom_id']);
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    
    $sql = "INSERT INTO children (username, birthdate, gender, parent_id, classroom_id, teacher_id) VALUES ('$username', '$birthdate', '$gender', '$parent_id', '$classroom_id', '$teacher_id')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "เพิ่มข้อมูลเด็กเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// แก้ไขข้อมูล
if (isset($_POST['edit'])) {
    $child_id = mysqli_real_escape_string($conn, $_POST['child_id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $parent_id = mysqli_real_escape_string($conn, $_POST['parent_id']);
    $classroom_id = mysqli_real_escape_string($conn, $_POST['classroom_id']);
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    
    $sql = "UPDATE children SET username='$username', birthdate='$birthdate', gender='$gender', parent_id='$parent_id', classroom_id='$classroom_id', teacher_id='$teacher_id' WHERE child_id='$child_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ลบข้อมูล
if (isset($_GET['delete'])) {
    $child_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM children WHERE child_id = '$child_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ดึงข้อมูลเด็กพร้อมชื่อผู้ปกครอง ห้องเรียน และครูประจำชั้น
$children = $conn->query("SELECT c.*, p.username as parent_name, cl.name as classroom_name, t.name as teacher_name FROM children c LEFT JOIN parents p ON c.parent_id = p.parent_id LEFT JOIN classrooms cl ON c.classroom_id = cl.classroom_id LEFT JOIN teachers t ON c.teacher_id = t.teacher_id ORDER BY c.child_id DESC");
$parents = $conn->query("SELECT parent_id, username FROM parents ORDER BY username");
$classrooms = $conn->query("SELECT classroom_id, name FROM classrooms ORDER BY name");
$teachers = $conn->query("SELECT teacher_id, name FROM teachers ORDER BY name");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการข้อมูลเด็ก</title>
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
                <a href="manage_children.php" class="active"><i class="bi bi-emoji-smile"></i> จัดการเด็ก</a>
                <a href="manage_attendance.php"><i class="bi bi-calendar-check"></i> บันทึกการเข้าเรียน</a>
                <a href="manage_health.php"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</a>
                <a href="manage_payments.php"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</a>
                <hr style="border-color: rgba(255,255,255,0.3);">
                <a href="index.php"><i class="bi bi-house"></i> กลับหน้าแรก</a>
                <a href="logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </div>

            <div class="col-md-10 p-4">
                <h2 class="mb-4"><i class="bi bi-emoji-smile"></i> จัดการข้อมูลเด็ก</h2>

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
                    <i class="bi bi-plus-circle"></i> เพิ่มเด็กใหม่
                </button>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>รหัส</th>
                                        <th>ชื่อ-นามสกุล</th>
                                        <th>วันเกิด</th>
                                        <th>เพศ</th>
                                        <th>ผู้ปกครอง</th>
                                        <th>ห้องเรียน</th>
                                        <th>ครูประจำชั้น</th>
                                        <th>จัดการ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $children->fetch_assoc()): ?>
                                    <tr>
                                        <td><?php echo $row['child_id']; ?></td>
                                        <td><?php echo $row['username']; ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($row['birthdate'])); ?></td>
                                        <td><?php echo $row['gender']; ?></td>
                                        <td><?php echo $row['parent_name'] ?? '-'; ?></td>
                                        <td><?php echo $row['classroom_name'] ?? '-'; ?></td>
                                        <td><?php echo $row['teacher_name'] ?? '-'; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['child_id']; ?>">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <a href="?delete=<?php echo $row['child_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>

                                    <!-- Modal แก้ไข -->
                                    <div class="modal fade" id="editModal<?php echo $row['child_id']; ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header bg-warning">
                                                    <h5 class="modal-title"><i class="bi bi-pencil"></i> แก้ไขข้อมูลเด็ก</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <form method="POST">
                                                    <div class="modal-body">
                                                        <input type="hidden" name="child_id" value="<?php echo $row['child_id']; ?>">
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">ชื่อ-นามสกุล</label>
                                                                <input type="text" class="form-control" name="username" value="<?php echo $row['username']; ?>" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">วันเกิด</label>
                                                                <input type="date" class="form-control" name="birthdate" value="<?php echo $row['birthdate']; ?>" required>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">เพศ</label>
                                                                <select class="form-control" name="gender" required>
                                                                    <option value="ชาย" <?php echo ($row['gender'] == 'ชาย') ? 'selected' : ''; ?>>ชาย</option>
                                                                    <option value="หญิง" <?php echo ($row['gender'] == 'หญิง') ? 'selected' : ''; ?>>หญิง</option>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">ผู้ปกครอง</label>
                                                                <select class="form-control" name="parent_id">
                                                                    <option value="">-- เลือกผู้ปกครอง --</option>
                                                                    <?php 
                                                                    $parents_edit = $conn->query("SELECT parent_id, username FROM parents ORDER BY username");
                                                                    while ($p = $parents_edit->fetch_assoc()): 
                                                                    ?>
                                                                    <option value="<?php echo $p['parent_id']; ?>" <?php echo ($row['parent_id'] == $p['parent_id']) ? 'selected' : ''; ?>>
                                                                        <?php echo $p['username']; ?>
                                                                    </option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label">ห้องเรียน</label>
                                                                <select class="form-control" name="classroom_id">
                                                                    <option value="">-- เลือกห้องเรียน --</option>
                                                                    <?php 
                                                                    $classrooms_edit = $conn->query("SELECT classroom_id, name FROM classrooms ORDER BY name");
                                                                    while ($cl = $classrooms_edit->fetch_assoc()): 
                                                                    ?>
                                                                    <option value="<?php echo $cl['classroom_id']; ?>" <?php echo ($row['classroom_id'] == $cl['classroom_id']) ? 'selected' : ''; ?>>
                                                                        <?php echo $cl['name']; ?>
                                                                    </option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <label class="form-label"><i class="bi bi-person-badge"></i> ครูประจำชั้น</label>
                                                                <select class="form-control" name="teacher_id">
                                                                    <option value="">-- เลือกครูประจำชั้น --</option>
                                                                    <?php 
                                                                    $teachers_edit = $conn->query("SELECT teacher_id, name FROM teachers ORDER BY name");
                                                                    while ($t = $teachers_edit->fetch_assoc()): 
                                                                    ?>
                                                                    <option value="<?php echo $t['teacher_id']; ?>" <?php echo ($row['teacher_id'] == $t['teacher_id']) ? 'selected' : ''; ?>>
                                                                        <?php echo $t['name']; ?>
                                                                    </option>
                                                                    <?php endwhile; ?>
                                                                </select>
                                                            </div>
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
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-plus-circle"></i> เพิ่มเด็กใหม่</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ชื่อ-นามสกุล</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">วันเกิด</label>
                                <input type="date" class="form-control" name="birthdate" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">เพศ</label>
                                <select class="form-control" name="gender" required>
                                    <option value="">-- เลือกเพศ --</option>
                                    <option value="ชาย">ชาย</option>
                                    <option value="หญิง">หญิง</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ผู้ปกครอง</label>
                                <select class="form-control" name="parent_id">
                                    <option value="">-- เลือกผู้ปกครอง --</option>
                                    <?php while ($p = $parents->fetch_assoc()): ?>
                                    <option value="<?php echo $p['parent_id']; ?>"><?php echo $p['username']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ห้องเรียน</label>
                                <select class="form-control" name="classroom_id">
                                    <option value="">-- เลือกห้องเรียน --</option>
                                    <?php while ($cl = $classrooms->fetch_assoc()): ?>
                                    <option value="<?php echo $cl['classroom_id']; ?>"><?php echo $cl['name']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label"><i class="bi bi-person-badge"></i> ครูประจำชั้น</label>
                                <select class="form-control" name="teacher_id">
                                    <option value="">-- เลือกครูประจำชั้น --</option>
                                    <?php while ($t = $teachers->fetch_assoc()): ?>
                                    <option value="<?php echo $t['teacher_id']; ?>"><?php echo $t['name']; ?></option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ยกเลิก</button>
                        <button type="submit" name="add" class="btn btn-primary">เพิ่มข้อมูล</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>