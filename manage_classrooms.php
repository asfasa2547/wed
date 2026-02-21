<?php
// นำเข้าไฟล์ config.php เพื่อเชื่อมต่อฐานข้อมูลและเริ่ม session
require_once 'config.php';

// ตรวจสอบว่า admin เข้าสู่ระบบหรือไม่ หากไม่ให้ redirect ไปหน้า login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// ตัวแปรเก็บข้อความสำเร็จและข้อผิดพลาด
$success = '';
$error = '';

// ==================== เพิ่มข้อมูลห้องเรียน ====================
if (isset($_POST['add'])) {
    // ดึงค่าจากฟอร์ม และป้องกัน SQL Injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    
    // คำสั่ง SQL เพิ่มข้อมูลห้องเรียน
    $sql = "INSERT INTO classrooms (username, name, teacher_id) VALUES ('$username', '$name', '$teacher_id')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "เพิ่มข้อมูลห้องเรียนเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ==================== แก้ไขข้อมูลห้องเรียน ====================
if (isset($_POST['edit'])) {
    // ดึงค่าจากฟอร์ม
    $classroom_id = mysqli_real_escape_string($conn, $_POST['classroom_id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $teacher_id = mysqli_real_escape_string($conn, $_POST['teacher_id']);
    
    // คำสั่ง SQL แก้ไขข้อมูล
    $sql = "UPDATE classrooms SET username='$username', name='$name', teacher_id='$teacher_id' WHERE classroom_id='$classroom_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ==================== ลบข้อมูลห้องเรียน ====================
if (isset($_GET['delete'])) {
    $classroom_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM classrooms WHERE classroom_id = '$classroom_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ==================== ดึงข้อมูลห้องเรียนและครู ====================
$classrooms = $conn->query("
    SELECT c.*, t.name as teacher_name 
    FROM classrooms c 
    LEFT JOIN teachers t ON c.teacher_id = t.teacher_id 
    ORDER BY c.classroom_id DESC
");

// ดึงข้อมูลครูทั้งหมดเพื่อใช้ใน select dropdown
$teachers = $conn->query("SELECT teacher_id, name FROM teachers ORDER BY name");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการห้องเรียน</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }

        /* Sidebar */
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
        <!-- Sidebar -->
        <div class="col-md-2 sidebar">
            <div class="text-center mb-4">
                <i class="bi bi-house-heart-fill" style="font-size: 50px;"></i>
                <h5 class="mt-2">ศูนย์พัฒนาเด็กเล็ก</h5>
                <small><?php echo $_SESSION['admin_username']; ?></small>
            </div>
            <hr style="border-color: rgba(255,255,255,0.3);">
            <!-- ลิงก์เมนู -->
            <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="manage_admin.php"><i class="bi bi-shield-lock"></i> จัดการ Admin</a>
            <a href="manage_parents.php"><i class="bi bi-people"></i> จัดการผู้ปกครอง</a>
            <a href="manage_teachers.php"><i class="bi bi-person-badge"></i> จัดการครู</a>
            <a href="manage_classrooms.php" class="active"><i class="bi bi-door-open"></i> จัดการห้องเรียน</a>
            <a href="manage_children.php"><i class="bi bi-emoji-smile"></i> จัดการเด็ก</a>
            <a href="manage_attendance.php"><i class="bi bi-calendar-check"></i> บันทึกการเข้าเรียน</a>
            <a href="manage_health.php"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</a>
            <a href="manage_payments.php"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</a>
            <hr style="border-color: rgba(255,255,255,0.3);">
                            <a href="index.php"><i class="bi bi-house"></i> กลับหน้าแรก</a>

            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4"><i class="bi bi-door-open"></i> จัดการห้องเรียน</h2>

            <!-- แสดงข้อความสำเร็จ -->
            <?php if ($success): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle"></i> <?php echo $success; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- แสดงข้อความข้อผิดพลาด -->
            <?php if ($error): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle"></i> <?php echo $error; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- ปุ่มเปิด Modal เพิ่มห้องเรียน -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> เพิ่มห้องเรียน
            </button>

            <!-- ตารางแสดงข้อมูลห้องเรียน -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>รหัส</th>
                                    <th>ชื่อห้อง (ID)</th>
                                    <th>ชื่อห้องเรียน</th>
                                    <th>ครูประจำชั้น</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $classrooms->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['classroom_id']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td><?php echo $row['name']; ?></td>
                                    <td><?php echo $row['teacher_name'] ?? '-'; ?></td>
                                    <td>
                                        <!-- ปุ่มแก้ไข -->
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['classroom_id']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- ปุ่มลบ -->
                                        <a href="?delete=<?php echo $row['classroom_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal แก้ไข -->
                                <div class="modal fade" id="editModal<?php echo $row['classroom_id']; ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">แก้ไขข้อมูลห้องเรียน</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="classroom_id" value="<?php echo $row['classroom_id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">ชื่อห้อง (ID)</label>
                                                        <input type="text" class="form-control" name="username" value="<?php echo $row['username']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">ชื่อห้องเรียน</label>
                                                        <input type="text" class="form-control" name="name" value="<?php echo $row['name']; ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">ครูประจำชั้น</label>
                                                        <select class="form-control" name="teacher_id">
                                                            <option value="">-- เลือกครู --</option>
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

<!-- Modal เพิ่มห้องเรียน -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">เพิ่มห้องเรียนใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ชื่อห้อง (ID)</label>
                        <input type="text" class="form-control" name="username" placeholder="เช่น A1, B2" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ชื่อห้องเรียน</label>
                        <input type="text" class="form-control" name="name" placeholder="เช่น ห้องดอกไม้">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ครูประจำชั้น</label>
                        <select class="form-control" name="teacher_id">
                            <option value="">-- เลือกครู --</option>
                            <?php while ($t = $teachers->fetch_assoc()): ?>
                            <option value="<?php echo $t['teacher_id']; ?>"><?php echo $t['name']; ?></option>
                            <?php endwhile; ?>
                        </select>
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

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
