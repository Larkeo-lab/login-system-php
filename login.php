<?php
session_start();
require_once 'db.php';

// ตรวจสอบว่ามีการส่ง POST มาหรือไม่
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// รับค่าจากฟอร์ม
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

// ตรวจสอบว่ากรอกครบหรือไม่
if (empty($username) || empty($password)) {
    $_SESSION['error'] = 'ກະລຸນາປ້ອນ username ແລະ password';
    header('Location: index.php');
    exit();
}

// ค้นหา user ในฐานข้อมูล
$stmt = $conn->prepare("SELECT uid, fullName, username, passoword, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

// ตรวจสอบว่าพบ user หรือไม่
if ($result->num_rows === 0) {
    $_SESSION['error'] = 'ບໍ່ພົບຜູ້ໃຊ້ນີ້ໃນລະບົບ';
    header('Location: index.php');
    exit();
}

$user = $result->fetch_assoc();

// ตรวจสอบ password
if (!password_verify($password, $user['passoword'])) {
    $_SESSION['error'] = 'Password ບໍ່ຖືກຕ້ອງ';
    header('Location: index.php');
    exit();
}

// Login สำเร็จ - สร้าง session
$_SESSION['uid'] = $user['uid'];
$_SESSION['username'] = $user['username'];
$_SESSION['fullName'] = $user['fullName'];
$_SESSION['role'] = $user['role'];
$_SESSION['login_time'] = time();

// Redirect ไป dashboard
header('Location: dashboard.php');
exit();
?>
