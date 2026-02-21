<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "childcare";

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ตั้งค่า charset
$conn->set_charset("utf8mb4");

// ข้อมูล Admin เริ่มต้น
$admin_username = "admin";
$admin_password = "admin123"; // รหัสผ่านเริ่มต้น
$admin_email = "admin@childcare.com";

// เข้ารหัสรหัสผ่าน
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// ตรวจสอบว่ามี Admin อยู่แล้วหรือไม่
$check = $conn->query("SELECT * FROM admin WHERE username = '$admin_username'");
$message = "";

if ($check->num_rows > 0) {
    $message = "⚠️ มี Admin username: <b>$admin_username</b> อยู่ในระบบแล้ว<br>ลบข้อมูลเก่าออกก่อนหากต้องการสร้างใหม่";
} else {
    $sql = "INSERT INTO admin (username, password, email) VALUES ('$admin_username', '$hashed_password', '$admin_email')";
    if ($conn->query($sql) === TRUE) {
        $message = "✅ สร้าง Admin สำเร็จ!<br><br>";
        $message .= "Username: <b>$admin_username</b><br>";
        $message .= "Password: <b>$admin_password</b><br>";
        $message .= "Email: <b>$admin_email</b><br><br>";
        $message .= "<a href='login.php'>ไปหน้าเข้าสู่ระบบ</a>";
    } else {
        $message = "❌ เกิดข้อผิดพลาด: " . $conn->error;
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สร้าง Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        .container {
            background: white;
            max-width: 500px;
            margin: 50px auto;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 10px;
            text-align: center;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a:hover {
            background: #5a67d8;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php echo $message; ?>
    </div>
</body>
</html>
