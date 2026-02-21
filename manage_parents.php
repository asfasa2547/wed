<?php
require_once 'config.php'; // เชื่อมต่อฐานข้อมูลและ session

// ตรวจสอบว่าผู้ใช้ล็อกอินเป็น admin หรือไม่
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php"); // หากไม่ใช่ admin ให้กลับไปหน้า login
    exit();
}

// ตัวแปรแจ้งเตือน
$success = '';
$error = '';

// ============================
// เพิ่มข้อมูลผู้ปกครอง
// ============================
if (isset($_POST['add'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username'])); // ชื่อ-นามสกุล
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));       // เบอร์โทร
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));   // ที่อยู่
    
    // คำสั่ง SQL เพิ่มข้อมูล
    $sql = "INSERT INTO parents (username, phone, address) VALUES ('$username', '$phone', '$address')";
    
    // ประมวลผล SQL
    if ($conn->query($sql) === TRUE) {
        $success = "เพิ่มข้อมูลผู้ปกครองเรียบร้อยแล้ว"; // แจ้งผลสำเร็จ
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error; // แจ้งข้อผิดพลาด
    }
}

// ============================
// แก้ไขข้อมูลผู้ปกครอง
// ============================
if (isset($_POST['edit'])) {
    $parent_id = mysqli_real_escape_string($conn, $_POST['parent_id']); // รหัสผู้ปกครอง
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    
    // คำสั่ง SQL แก้ไขข้อมูล
    $sql = "UPDATE parents SET username='$username', phone='$phone', address='$address' WHERE parent_id='$parent_id'";
    
    // ประมวลผล SQL
    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ============================
// ลบข้อมูลผู้ปกครอง
// ============================
if (isset($_GET['delete'])) {
    $parent_id = mysqli_real_escape_string($conn, $_GET['delete']); // รหัสผู้ปกครอง
    $sql = "DELETE FROM parents WHERE parent_id = '$parent_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ============================
// ดึงข้อมูลผู้ปกครองทั้งหมด
// ============================
$parents = $conn->query("SELECT * FROM parents ORDER BY parent_id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการผู้ปกครอง</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* ====== Sidebar CSS ====== */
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
        <!-- ====== Sidebar ====== -->
        <div class="col-md-2 sidebar">
            <div class="text-center mb-4">
                <i class="bi bi-house-heart-fill" style="font-size: 50px;"></i>
                <h5 class="mt-2">ศูนย์พัฒนาเด็กเล็ก</h5>
                <small><?php echo $_SESSION['admin_username']; ?></small>
            </div>
            <hr style="border-color: rgba(255,255,255,0.3);">
            <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="manage_admin.php"><i class="bi bi-shield-lock"></i> จัดการ Admin</a>
            <a href="manage_parents.php" class="active"><i class="bi bi-people"></i> จัดการผู้ปกครอง</a>
            <a href="manage_teachers.php"><i class="bi bi-person-badge"></i> จัดการครู</a>
            <a href="manage_classrooms.php"><i class="bi bi-door-open"></i> จัดการห้องเรียน</a>
            <a href="manage_children.php"><i class="bi bi-emoji-smile"></i> จัดการเด็ก</a>
            <a href="manage_attendance.php"><i class="bi bi-calendar-check"></i> บันทึกการเข้าเรียน</a>
            <a href="manage_health.php"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพ</a>
            <a href="manage_payments.php"><i class="bi bi-credit-card"></i> จัดการการชำระเงิน</a>
            <hr style="border-color: rgba(255,255,255,0.3);">
                            <a href="index.php"><i class="bi bi-house"></i> กลับหน้าแรก</a>

            <a href="logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
        </div>

        <!-- ====== Main Content ====== -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4"><i class="bi bi-people"></i> จัดการผู้ปกครอง</h2>

            <!-- แสดงข้อความแจ้งเตือน -->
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

            <!-- ปุ่มเพิ่มผู้ปกครอง -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> เพิ่มผู้ปกครอง
            </button>

            <!-- ====== ตารางผู้ปกครอง ====== -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>รหัส</th>
                                    <th>ชื่อ-นามสกุล</th>
                                    <th>เบอร์โทร</th>
                                    <th>ที่อยู่</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $parents->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['parent_id']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td><?php echo $row['phone']; ?></td>
                                    <td><?php echo $row['address']; ?></td>
                                    <td>
                                        <!-- ปุ่มแก้ไข -->
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['parent_id']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- ปุ่มลบ -->
                                        <a href="?delete=<?php echo $row['parent_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal แก้ไขผู้ปกครอง -->
                                <div class="modal fade" id="editModal<?php echo $row['parent_id']; ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">แก้ไขข้อมูลผู้ปกครอง</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="parent_id" value="<?php echo $row['parent_id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">ชื่อ-นามสกุล</label>
                                                        <input type="text" class="form-control" name="username" value="<?php echo $row['username']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">เบอร์โทร</label>
                                                        <input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>">
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">ที่อยู่</label>
                                                        <textarea class="form-control" name="address" rows="3"><?php echo $row['address']; ?></textarea>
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

<!-- Modal เพิ่มผู้ปกครองใหม่ -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">เพิ่มผู้ปกครองใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ชื่อ-นามสกุล</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">เบอร์โทร</label>
                        <input type="text" class="form-control" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ที่อยู่</label>
                        <textarea class="form-control" name="address" rows="3"></textarea>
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
