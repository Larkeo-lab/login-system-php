<?php
session_start();
require_once 'db.php';

// ตรวจสอบว่า Login หรือยัง
if (!isset($_SESSION['username'])) {
    $_SESSION['error'] = 'ກະລຸນາ Login ກ່ອນເຂົ້າໃຊ້ລະບົບ';
    header('Location: index.php');
    exit();
}

$uid = $_SESSION['uid'];
$username = $_SESSION['username'];
$fullName = isset($_SESSION['fullName']) ? $_SESSION['fullName'] : '';
$login_time = isset($_SESSION['login_time']) ? $_SESSION['login_time'] : time();
$session_duration = time() - $login_time;

// ดึงข้อมูล role จากฐานข้อมูล
$role_name = 'N/A';
if (isset($_SESSION['role'])) {
    $role_stmt = $conn->prepare("SELECT name FROM roles WHERE rid = ?");
    $role_stmt->bind_param("i", $_SESSION['role']);
    $role_stmt->execute();
    $role_result = $role_stmt->get_result();
    if ($role_row = $role_result->fetch_assoc()) {
        $role_name = $role_row['name'];
    }
    $role_stmt->close();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        .content {
            padding: 40px;
        }
        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }
        .user-info h2 {
            color: #333;
            margin-bottom: 15px;
        }
        .info-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            font-weight: 600;
            color: #555;
            width: 180px;
        }
        .info-value {
            color: #333;
        }
        .welcome {
            text-align: center;
            font-size: 18px;
            color: #555;
            margin-bottom: 30px;
        }
        .btn-logout {
            display: inline-block;
            padding: 12px 30px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-logout:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .btn-primary {
            display: inline-block;
            padding: 12px 30px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
        .btn-primary:hover {
            background: #5a67d8;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        .button-container {
            text-align: center;
            margin-top: 30px;
        }
        .success-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>📊 Dashboard</h1>
            <span class="success-badge">✓ Logged In</span>
        </div>
        
        <div class="content">
            <p class="welcome">
                ຍິນດີຕ້ອນຮັບເຂົ້າສູ່ລະບົບ! 🎉
            </p>
            
            <div class="user-info">
                <h2>ຂໍ້ມູນຜູ້ໃຊ້:</h2>
                <div class="info-row">
                    <div class="info-label">ຊື່ເຕັມ (Full Name):</div>
                    <div class="info-value"><?php echo htmlspecialchars($fullName); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Username:</div>
                    <div class="info-value"><?php echo htmlspecialchars($username); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">ບົດບາດ (Role):</div>
                    <div class="info-value"><?php echo htmlspecialchars($role_name); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">ເວລາ Login:</div>
                    <div class="info-value"><?php echo date('Y-m-d H:i:s', $login_time); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">ໄລຍະເວລາ Session:</div>
                    <div class="info-value"><?php echo gmdate('H:i:s', $session_duration); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">User ID:</div>
                    <div class="info-value"><?php echo htmlspecialchars($uid); ?></div>
                </div>
            </div>
            
            <div class="button-container">
                <a href="admin.php" class="btn-primary">ຈັດການບັນຊີຜູ້ໃຊ້</a>
            </div>
            <div class="button-container">
                <a href="logout.php" class="btn-logout">🚪 Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
