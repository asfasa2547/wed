<?php
require_once 'config.php';   // เรียกไฟล์ config.php มาเชื่อมฐานข้อมูล

// ตัวแปรสำหรับเก็บข้อความ error กรณีล็อกอินไม่สำเร็จ
$error = '';

// เช็กว่ามีการส่งฟอร์มแบบ POST เข้ามาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ดึงค่าจากฟอร์ม และใช้ mysqli_real_escape_string กัน SQL Injection
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];
    
    // คำสั่ง SQL เลือกข้อมูล admin ตาม username
    $sql = "SELECT * FROM admin WHERE username = '$username'";
    $result = $conn->query($sql);
    
    // ถ้าพบ username ในฐานข้อมูล
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc(); // ดึงข้อมูลมาเก็บใน array
        
        // ตรวจสอบรหัสผ่านว่าถูกต้องหรือไม่ (ใช้ password_verify เทียบกับ hash)
        if (password_verify($password, $admin['password'])) {
            // ถ้าถูกต้อง → สร้าง session เก็บสถานะการล็อกอิน
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['admin_username'] = $admin['username'];
            
            // ส่งผู้ใช้ไปหน้า dashboard
            header("Location: admin_dashboard.php");
            exit();
        } else {
            // ถ้ารหัสผ่านไม่ตรง
            $error = "รหัสผ่านไม่ถูกต้อง";
        }
    } else {
        // ถ้าไม่เจอ username
        $error = "ไม่พบชื่อผู้ใช้นี้ในระบบ";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ศูนย์พัฒนาเด็กเล็ก</title>
    <!-- เรียกใช้ Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- เรียกใช้ Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* จัดพื้นหลังแบบ gradient ให้เต็มจอ */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* กล่อง login */
        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 450px;
            width: 100%;
        }
        /* ส่วนหัวของ login */
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-header i {
            font-size: 60px;
            color: #667eea;
        }
        .login-header h2 {
            margin-top: 15px;
            color: #333;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-header">
            <!-- ไอคอน + ชื่อระบบ -->
            <i class="bi bi-house-heart-fill"></i>
            <h2>ระบบจัดการศูนย์พัฒนาเด็กเล็ก</h2>
            <p class="text-muted">เข้าสู่ระบบผู้ดูแลระบบ</p>
        </div>

        <!-- ถ้ามี error จะแสดง Alert -->
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- ฟอร์มเข้าสู่ระบบ -->
        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">ชื่อผู้ใช้</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" name="username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">รหัสผ่าน</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" name="password" required>
                </div>
            </div>

            <!-- ปุ่มเข้าสู่ระบบ -->
            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right"></i> เข้าสู่ระบบ
            </button>
        </form>
    </div>

    <!-- เรียกใช้ Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
