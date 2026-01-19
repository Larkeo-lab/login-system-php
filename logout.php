<?php
session_start();

// ทำลาย session ทั้งหมด
session_unset();
session_destroy();

// ไปหน้า login พร้อมข้อความ
session_start();
$_SESSION['error'] = 'ທ່ານອອກຈາກລະບົບແລ້ວ';

header('Location: index.php');
exit();
?>
