<?php
// เชื่อมต่อฐานข้อมูล
require_once 'config.php';

// นับจำนวนข้อมูลแต่ละตาราง
$count_parents = $conn->query("SELECT COUNT(*) as count FROM parents")->fetch_assoc()['count']; // จำนวนผู้ปกครองทั้งหมด
$count_teachers = $conn->query("SELECT COUNT(*) as count FROM teachers")->fetch_assoc()['count']; // จำนวนครูทั้งหมด
$count_classrooms = $conn->query("SELECT COUNT(*) as count FROM classrooms")->fetch_assoc()['count']; // จำนวนห้องเรียนทั้งหมด
$count_children = $conn->query("SELECT COUNT(*) as count FROM children")->fetch_assoc()['count']; // จำนวนเด็กทั้งหมด
$count_attendance = $conn->query("SELECT COUNT(*) as count FROM attendance WHERE date = CURDATE()")->fetch_assoc()['count']; // จำนวนเด็กที่มาเรียนวันนี้
$count_payments_pending = $conn->query("SELECT COUNT(*) as count FROM payments WHERE status = 'ค้างชำระ'")->fetch_assoc()['count']; // จำนวนการชำระเงินค้าง
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ศูนย์พัฒนาเด็กเล็ก</title>

    <!-- นำเข้า Bootstrap CSS และไอคอน -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        /* พื้นหลังของหน้า */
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

        /* การ์ดสถิติ */
        .stat-card {
            border-radius: 15px;
            padding: 25px;
            color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .stat-card i { font-size: 40px; opacity: 0.8; } /* ไอคอนใหญ่ด้านบน */
        .stat-card h3 { font-size: 2.5rem; font-weight: bold; margin: 10px 0; } /* ตัวเลขสถิติ */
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
                    <small><?php echo $_SESSION['admin_username']; ?></small> <!-- ชื่อผู้ดูแลระบบ -->
                </div>
                <hr style="border-color: rgba(255,255,255,0.3);">

                <!-- เมนู Sidebar -->
                <a href="admin_dashboard.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                <a href="manage_admin.php"><i class="bi bi-shield-lock"></i> จัดการ Admin</a>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="bi bi-speedometer2"></i> Dashboard</h2>
                </div>

                <!-- การ์ดแสดงสถิติ -->
                <div class="row g-4">
                    <!-- ผู้ปกครองทั้งหมด -->
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="bi bi-people"></i>
                            <h3><?php echo $count_parents; ?></h3>
                            <p class="mb-0">ผู้ปกครองทั้งหมด</p>
                        </div>
                    </div>

                    <!-- ครูทั้งหมด -->
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="bi bi-person-badge"></i>
                            <h3><?php echo $count_teachers; ?></h3>
                            <p class="mb-0">ครูทั้งหมด</p>
                        </div>
                    </div>

                    <!-- ห้องเรียนทั้งหมด -->
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="bi bi-door-open"></i>
                            <h3><?php echo $count_classrooms; ?></h3>
                            <p class="mb-0">ห้องเรียนทั้งหมด</p>
                        </div>
                    </div>

                    <!-- เด็กทั้งหมด -->
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                            <i class="bi bi-emoji-smile"></i>
                            <h3><?php echo $count_children; ?></h3>
                            <p class="mb-0">เด็กทั้งหมด</p>
                        </div>
                    </div>

                    <!-- มาเรียนวันนี้
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                            <i class="bi bi-calendar-check"></i>
                            <h3><?php echo $count_attendance; ?></h3>
                            <p class="mb-0">มาเรียนวันนี้</p>
                        </div>
                    </div> -->

                    <!-- ค้างชำระ -->
                    <div class="col-md-4">
                        <div class="stat-card" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%);">
                            <i class="bi bi-exclamation-triangle"></i>
                            <h3><?php echo $count_payments_pending; ?></h3>
                            <p class="mb-0">ค้างชำระ</p>
                        </div>
                    </div>
                </div>
             </div>  
         </div>  
     </div>  
 </div>   

 <!-- นำเข้า Bootstrap JS -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
