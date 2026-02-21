<?php
/**
 * data.php
 * ใช้สร้างฐานข้อมูลและตารางทั้งหมด + สร้าง Admin เริ่มต้น
 */

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "childcare";

// เชื่อมต่อ MySQL
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("การเชื่อมต่อล้มเหลว: " . $conn->connect_error);
}

// สร้างฐานข้อมูล
$sql = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci";
if ($conn->query($sql) === TRUE) {
    echo "✅ สร้างฐานข้อมูลเรียบร้อย<br>";
} else {
    die("❌ ผิดพลาด: " . $conn->error);
}

$conn->select_db($dbname);

// ---------------------------
// ตาราง admin
$conn->query("CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ตาราง parents
$conn->query("CREATE TABLE IF NOT EXISTS parents (
    parent_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ตาราง teachers
$conn->query("CREATE TABLE IF NOT EXISTS teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150),
    phone VARCHAR(20),
    specialty VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ตาราง classrooms
$conn->query("CREATE TABLE IF NOT EXISTS classrooms (
    classroom_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    name VARCHAR(150),
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ตาราง children
$conn->query("CREATE TABLE IF NOT EXISTS children (
    child_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    birthdate DATE,
    gender ENUM('ชาย','หญิง') NOT NULL,
    parent_id INT,
    classroom_id INT,
    FOREIGN KEY (parent_id) REFERENCES parents(parent_id) ON DELETE SET NULL,
    FOREIGN KEY (classroom_id) REFERENCES classrooms(classroom_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ตาราง attendance
$conn->query("CREATE TABLE IF NOT EXISTS attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT,
    date DATE NOT NULL,
    status ENUM('มา','ขาด','สาย','ลา') NOT NULL,
    FOREIGN KEY (child_id) REFERENCES children(child_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

// ตาราง health_records
$conn->query("CREATE TABLE IF NOT EXISTS health_records (
    record_id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT,
    date DATE NOT NULL,
    weight DECIMAL(5,2),
    height DECIMAL(5,2),
    notes TEXT,
    FOREIGN KEY (child_id) REFERENCES children(child_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");



// ตาราง payments
$conn->query("CREATE TABLE IF NOT EXISTS payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    child_id INT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    daily_rate DECIMAL(10,2) DEFAULT 200.00,
    amount DECIMAL(10,2) GENERATED ALWAYS AS ((DATEDIFF(end_date, start_date) + 1) * daily_rate) STORED,
    type VARCHAR(50),
    status ENUM('จ่ายแล้ว','ค้างชำระ') NOT NULL,
    slip VARCHAR(255), -- เก็บ path ของสลิป เช่น uploads/slips/payment1.jpg
    FOREIGN KEY (child_id) REFERENCES children(child_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");



// ตาราง Teacher_Classroom
$conn->query("CREATE TABLE IF NOT EXISTS Teacher_Classroom (
    teacher_classroom_id INT AUTO_INCREMENT PRIMARY KEY,
    classroom_id INT,
    teacher_id INT,
    FOREIGN KEY (classroom_id) REFERENCES classrooms(classroom_id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

echo "✅ สร้างตารางทั้งหมดเรียบร้อยแล้ว<br><br>";

// ---------------------------
// สร้าง Admin เริ่มต้น
// ---------------------------

$admin_username = "admin";
$admin_password = "admin123";
$admin_email = "admin@childcare.com";

// ตรวจสอบว่ามี Admin อยู่แล้วหรือไม่
$check = $conn->query("SELECT * FROM admin WHERE username = '$admin_username'");

if ($check->num_rows > 0) {
    echo "⚠️ มี Admin อยู่ในระบบแล้ว<br>";
} else {
    // เข้ารหัสรหัสผ่าน
    $hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);
    
    // เพิ่ม Admin ใหม่
    $sql_admin = "INSERT INTO admin (username, password, email) VALUES ('$admin_username', '$hashed_password', '$admin_email')";
    
    if ($conn->query($sql_admin) === TRUE) {
        echo "✅ <b>สร้าง Admin เริ่มต้นสำเร็จ!</b><br><br>";
        echo "📌 <b>ข้อมูลสำหรับเข้าสู่ระบบ:</b><br>";
    } else {
        echo "❌ เกิดข้อผิดพลาดในการสร้าง Admin: " . $conn->error;
    }
}

$conn->close();
?>
