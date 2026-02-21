<?php
require_once 'config.php';
// นับจำนวนเด็กทั้งหมดในตาราง children
$count_children = $conn->query("SELECT COUNT(*) as count FROM children")->fetch_assoc()['count'];

// นับจำนวนครูทั้งหมดในตาราง teachers
$count_teachers = $conn->query("SELECT COUNT(*) as count FROM teachers")->fetch_assoc()['count'];

// นับจำนวนห้องเรียนทั้งหมดในตาราง classrooms
$count_classrooms = $conn->query("SELECT COUNT(*) as count FROM classrooms")->fetch_assoc()['count'];


// ดึงข้อมูลสุขภาพเด็กล่าสุด 6 รายการ
$health_records = $conn->query("SELECT h.*, c.username as child_name FROM health_records h LEFT JOIN children c ON h.child_id = c.child_id ORDER BY h.date DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ศูนย์พัฒนาเด็กเล็ก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        .hero-section h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .hero-section p {
            font-size: 1.3rem;
            opacity: 0.9;
        }
        .stat-box {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .stat-box:hover {
            transform: translateY(-10px);
        }
        .stat-box i {
            font-size: 50px;
            margin-bottom: 15px;
        }
        .stat-box h3 {
            font-size: 2.5rem;
            font-weight: bold;
            margin: 10px 0;
        }
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: 100%;
        }
        .feature-card i {
            font-size: 60px;
            margin-bottom: 20px;
            color: #667eea;
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-admin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: bold;
        }
        .btn-admin:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-house-heart-fill" style="color: #667eea; font-size: 30px;"></i>
                <strong style="color: #667eea;">ศูนย์พัฒนาเด็กเล็ก</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">เกี่ยวกับเรา</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">บริการ</a>
                    </li>
                      <li class="nav-item">
                        <a class="nav-link" href="#Health">สุขภาพเด็ก</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#contact">ติดต่อเรา</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-admin ms-3" href="login.php">
                            <i class="bi bi-shield-lock"></i> เข้าสู่ระบบ Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <i class="bi bi-house-heart-fill" style="font-size: 100px;"></i>
            <h1>ยินดีต้อนรับสู่ศูนย์พัฒนาเด็กเล็ก</h1>
            <p>พื้นที่แห่งการเรียนรู้และพัฒนาศักยภาพของลูกน้อย</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="py-5" id="about">
        <div class="container">

            <div class="row align-items-center">
                <div class="col-md-6">
                    <img style=" max-width: 75%; height: auto; " src="download.png" alt="Childcare" class="img-fluid rounded shadow">
                </div>
                <div style="font-size: 20px; " class="col-md-6">
                    <h2 style="color: #667eea;">พัฒนาศักยภาพลูกน้อยของคุณ</h2>
                    <p >ศูนย์พัฒนาเด็กเล็กของเรามุ่งเน้นการพัฒนาทักษะทางด้านร่างกาย จิตใจ อารมณ์ และสังคม ด้วยหลักสูตรที่ได้มาตรฐาน และครูผู้สอนที่มีประสบการณ์</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill" style="color: #43e97b;"></i> หลักสูตรมาตรฐานตามวัย</li>
                        <li><i class="bi bi-check-circle-fill" style="color: #43e97b;"></i> ครูผู้สอนมืออาชีพ</li>
                     
                        <li><i class="bi bi-check-circle-fill" style="color: #43e97b;"></i> ติดตามพัฒนาการอย่างใกล้ชิด</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-5" style="background: #f8f9fa;" id="services">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: #667eea; font-weight: bold;">บริการของเรา</h2>
                <p class="text-muted">บริการที่ครอบคลุมเพื่อการพัฒนาที่ดีที่สุด</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-calendar-check"></i>
                        <h5>บันทึกการเข้าเรียน</h5>
                        <p class="text-muted">ติดตามการเข้าเรียนของลูกน้อยได้ทุกวัน</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-heart-pulse"></i>
                        <h5>บันทึกสุขภาพ</h5>
                        <p class="text-muted">ติดตามน้ำหนัก ส่วนสูง และพัฒนาการ</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-book"></i>
                        <h5>หลักสูตรมาตรฐาน</h5>
                        <p class="text-muted">หลักสูตรที่เหมาะสมกับช่วงวัย</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card">
                        <i class="bi bi-shield-check"></i>
                        <h5>ความปลอดภัย</h5>
                        <p class="text-muted">สภาพแวดล้อมปลอดภัยสำหรับเด็ก</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Health Records Section -->
    <section class="py-5" id="Health">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: #667eea; font-weight: bold;"><i class="bi bi-heart-pulse"></i> บันทึกสุขภาพเด็กล่าสุด</h2>
                <p class="text-muted">ติดตามพัฒนาการด้านสุขภาพของเด็ก ๆ</p>
            </div>
            
            <?php if ($health_records->num_rows > 0): ?>
            <div class="row g-4">
                <?php while ($record = $health_records->fetch_assoc()): ?>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3">
                                    <i class="bi bi-person-circle" style="color: #667eea; font-size: 30px;"></i>
                                </div>
                                <div>
                                    <h5 class="mb-0"><?php echo $record['child_name'] ?? 'ไม่ระบุ'; ?></h5>
                                    <small class="text-muted">
                                        <i class="bi bi-calendar-event"></i> <?php echo date('d/m/Y', strtotime($record['date'])); ?>
                                    </small>
                                </div>
                            </div>
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <i class="bi bi-bar-chart-line" style="color: #43e97b; font-size: 24px;"></i>
                                        <h4 class="mt-2 mb-0" style="color: #43e97b;"><?php echo $record['weight'] ?? '-'; ?></h4>
                                        <small class="text-muted">กิโลกรัม</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 bg-light rounded">
                                        <i class="bi bi-arrows-expand" style="color: #4facfe; font-size: 24px;"></i>
                                        <h4 class="mt-2 mb-0" style="color: #4facfe;"><?php echo $record['height'] ?? '-'; ?></h4>
                                        <small class="text-muted">เซนติเมตร</small>
                                    </div>
                                </div>
                            </div>
                            <?php if (!empty($record['notes'])): ?>
                            <div class="mt-3">
                                <small class="text-muted">
                                    <i class="bi bi-chat-left-text"></i> <?php echo $record['notes']; ?>
                                </small>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-clipboard-data" style="font-size: 80px; color: #ccc;"></i>
                <p class="text-muted mt-3">ยังไม่มีข้อมูลบันทึกสุขภาพ</p>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5" id="contact">
        <div class="container">
            <div class="text-center mb-5">
                <h2 style="color: #667eea; font-weight: bold;">ติดต่อเรา</h2>
                <p class="text-muted">สอบถามข้อมูลเพิ่มเติมได้ที่</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card border-0 shadow-lg">
                        <div class="card-body p-5">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <i class="bi bi-geo-alt-fill" style="color: #667eea; font-size: 24px;"></i>
                                    <h5 class="mt-2">ที่อยู่</h5>
                                    <p class="text-muted">15/3 หมู่3 ต.รูสะมิแล อ.เมือง จ.ปัตตานี </p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <i class="bi bi-telephone-fill" style="color: #667eea; font-size: 24px;"></i>
                                    <h5 class="mt-2">โทรศัพท์</h5>
                                    <p class="text-muted">02-123-4567<br>089-123-4567</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <i class="bi bi-envelope-fill" style="color: #667eea; font-size: 24px;"></i>
                                    <h5 class="mt-2">อีเมล</h5>
                                    <p class="text-muted">asfar@gmail.com</p>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <i class="bi bi-clock-fill" style="color: #667eea; font-size: 24px;"></i>
                                    <h5 class="mt-2">เวลาทำการ</h5>
                                    <p class="text-muted">จันทร์-ศุกร์: 08:00-16:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div class="container text-center">
            <p class="mb-0"><small>พัฒนาด้วย ❤️ เพื่อการพัฒนาเด็กไทย</small></p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>