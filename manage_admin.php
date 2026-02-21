<?php

// หน้าแสดงและจัดการ Admin
// ======================

require_once 'config.php';

// ======================
// ตรวจสอบการเข้าสู่ระบบ admin
// ======================
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

// ======================
// ตัวแปรเก็บข้อความ success/error
// ======================
$success = '';
$error = '';

// ======================
// เพิ่ม Admin ใหม่
// ======================
if (isset($_POST['add'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    $sql = "INSERT INTO admin (username, password, email) VALUES ('$username', '$password', '$email')";
    
    if ($conn->query($sql) === TRUE) {
        $success = "เพิ่มข้อมูล Admin เรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ======================
// แก้ไข Admin
// ======================
if (isset($_POST['edit'])) {
    $admin_id = mysqli_real_escape_string($conn, $_POST['admin_id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "UPDATE admin SET username='$username', password='$password', email='$email' WHERE admin_id='$admin_id'";
    } else {
        $sql = "UPDATE admin SET username='$username', email='$email' WHERE admin_id='$admin_id'";
    }
    
    if ($conn->query($sql) === TRUE) {
        $success = "แก้ไขข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ======================
// ลบ Admin
// ======================
if (isset($_GET['delete'])) {
    $admin_id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM admin WHERE admin_id = '$admin_id'";
    
    if ($conn->query($sql) === TRUE) {
        $success = "ลบข้อมูลเรียบร้อยแล้ว";
    } else {
        $error = "เกิดข้อผิดพลาด: " . $conn->error;
    }
}

// ======================
// ดึงข้อมูล Admin ทั้งหมด
// ======================
$admins = $conn->query("SELECT * FROM admin ORDER BY admin_id DESC");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการ Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* ======================
           Body & Sidebar
           ====================== */
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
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
        /* ======================
           Card & Table
           ====================== */
        .card { border-radius: 15px; }
        .table-hover tbody tr:hover { background-color: #f1f1f1; }
        .modal-header { background: #667eea; color: white; }
        .btn-primary { background: #667eea; border: none; }
        .btn-primary:hover { background: #5a67d8; }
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
            <a href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="manage_admin.php" class="active"><i class="bi bi-shield-lock"></i> จัดการ Admin</a>
            <a href="manage_parents.php"><i class="bi bi-people"></i> จัดการผู้ปกครอง</a>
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

        <!-- Main Content -->
        <div class="col-md-10 p-4">
            <h2 class="mb-4"><i class="bi bi-shield-lock"></i> จัดการ Admin</h2>

            <!-- ข้อความ success/error -->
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

            <!-- ปุ่มเพิ่ม Admin -->
            <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="bi bi-plus-circle"></i> เพิ่ม Admin
            </button>

            <!-- ตารางแสดง Admin -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>รหัส</th>
                                    <th>ชื่อผู้ใช้</th>
                                    <th>อีเมล</th>
                                    <th>จัดการ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $admins->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo $row['admin_id']; ?></td>
                                    <td><?php echo $row['username']; ?></td>
                                    <td><?php echo $row['email']; ?></td>
                                    <td>
                                        <!-- ปุ่มแก้ไข -->
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?php echo $row['admin_id']; ?>">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <!-- ปุ่มลบ -->
                                        <a href="?delete=<?php echo $row['admin_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการลบ?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal แก้ไข Admin -->
                                <div class="modal fade" id="editModal<?php echo $row['admin_id']; ?>">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">แก้ไขข้อมูล Admin</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST">
                                                <div class="modal-body">
                                                    <input type="hidden" name="admin_id" value="<?php echo $row['admin_id']; ?>">
                                                    <div class="mb-3">
                                                        <label class="form-label">ชื่อผู้ใช้</label>
                                                        <input type="text" class="form-control" name="username" value="<?php echo $row['username']; ?>" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">รหัสผ่านใหม่ (เว้นว่างถ้าไม่ต้องการเปลี่ยน)</label>
                                                        <input type="password" class="form-control" name="password">
                                                        <small class="text-muted">หากต้องการเปลี่ยนรหัสผ่านให้กรอก ถ้าไม่ให้เว้นว่าง</small>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">อีเมล</label>
                                                        <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>" required>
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

<!-- Modal เพิ่ม Admin -->
<div class="modal fade" id="addModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">เพิ่ม Admin ใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">รหัสผ่าน</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">อีเมล</label>
                        <input type="email" class="form-control" name="email" required>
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
