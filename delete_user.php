<?php
session_start();
require_once 'db.php';

// ตรวจสอบว่า Login หรือยัง
if (!isset($_SESSION['username'])) {
    $_SESSION['error'] = 'ກະລຸນາ Login ກ່ອນເຂົ້າໃຊ້ລະບົບ';
    header('Location: index.php');
    exit();
}

$message = '';
$success = false;
$user_data = null;

// ตรวจสอบว่ามี user ID หรือไม่
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: admin.php');
    exit();
}

$user_id = intval($_GET['id']);

// ดึงข้อมูลผู้ใช้เพื่อแสดงก่อนลบ
$user_stmt = $conn->prepare("SELECT uid, fullName, username, email, tel FROM users WHERE uid = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result->num_rows === 0) {
    header('Location: admin.php');
    exit();
}

$user_data = $user_result->fetch_assoc();
$user_stmt->close();

// ป้องกันไม่ให้ลบตัวเอง
if ($_SESSION['uid'] == $user_id) {
    $message = '<div class="error">❌ ທ່ານບໍ່ສາມາດລຶບບັນຊີຂອງຕົວເອງໄດ້!</div>';
    $cannot_delete = true;
} else {
    $cannot_delete = false;
}

// ตรวจสอบว่ามีการยืนยันการลบหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$cannot_delete) {
    $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';
    
    if ($confirm === 'DELETE') {
        // ลบผู้ใช้
        $delete_stmt = $conn->prepare("DELETE FROM users WHERE uid = ?");
        $delete_stmt->bind_param("i", $user_id);
        
        if ($delete_stmt->execute()) {
            $success = true;
            $message = '<div class="success">✅ ລຶບຜູ້ໃຊ້ສຳເລັດແລ້ວ! ກຳລັງນຳທ່ານກັບໄປໜ້າ User Management...</div>';
            // Redirect หลังจาก 2 วินาที
            header("refresh:2;url=admin.php");
        } else {
            $message = '<div class="error">❌ ເກີດຂໍ້ຜິດພາດໃນການລຶບ: ' . $conn->error . '</div>';
        }
        
        $delete_stmt->close();
    } else {
        $message = '<div class="error">❌ ກະລຸນາພິມຄຳວ່າ "DELETE" ເພື່ອຢືນຢັນການລຶບ</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ລຶບຜູ້ໃຊ້</title>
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
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 40px;
        }
        .warning-box {
            background: #fff3cd;
            border: 2px solid #ffc107;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        .warning-box h3 {
            color: #856404;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .warning-box p {
            color: #856404;
            margin-bottom: 5px;
        }
        .user-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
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
            width: 150px;
        }
        .info-value {
            color: #333;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #dc3545;
        }
        .btn {
            width: 100%;
            padding: 12px;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.2s;
            margin-bottom: 10px;
        }
        .btn-danger {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
        }
        .btn-danger:hover {
            transform: translateY(-2px);
        }
        .btn-danger:disabled {
            background: #ccc;
            cursor: not-allowed;
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #dc3545;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .info-text {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🗑️ ລຶບຜູ້ໃຊ້</h1>
            <p>ລຶບຜູ້ໃຊ້ອອກຈາກລະບົບ</p>
        </div>
        
        <div class="content">
            <?php if (!$success): ?>
                <div class="warning-box">
                    <h3>
                        <span style="font-size: 24px;">⚠️</span>
                        ຄຳເຕືອນ!
                    </h3>
                    <p><strong>ການກະທຳນີ້ບໍ່ສາມາດຍົກເລີກໄດ້!</strong></p>
                    <p>ທ່ານກຳລັງຈະລຶບຜູ້ໃຊ້ອອກຈາກລະບົບຢ່າງຖາວອນ. ກະລຸນາກວດສອບຂໍ້ມູນໃຫ້ພໍໃຈກ່ອນດຳເນີນການ.</p>
                </div>
                
                <div class="user-info">
                    <h3 style="margin-bottom: 15px; color: #dc3545;">ຂໍ້ມູນຜູ້ໃຊ້ທີ່ຈະຖືກລຶບ:</h3>
                    <div class="info-row">
                        <div class="info-label">User ID:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['uid']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">ຊື່ເຕັມ:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['fullName']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Username:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['username']); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">Email:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['email'] ?? '-'); ?></div>
                    </div>
                    <div class="info-row">
                        <div class="info-label">ເບີໂທ:</div>
                        <div class="info-value"><?php echo htmlspecialchars($user_data['tel'] ?? '-'); ?></div>
                    </div>
                </div>
                
                <?php echo $message; ?>
                
                <?php if (!$cannot_delete): ?>
                <form method="POST">
                    <div class="form-group">
                        <label for="confirm">
                            ພິມຄຳວ່າ "<strong>DELETE</strong>" ເພື່ອຢືນຢັນການລຶບ:
                        </label>
                        <input type="text" id="confirm" name="confirm" required
                               placeholder="DELETE" autocomplete="off">
                        <div class="info-text">ພິມຕົວພິມໃຫຍ່ທັງໝົດ: DELETE</div>
                    </div>
                    
                    <button type="submit" class="btn btn-danger">🗑️ ລຶບຜູ້ໃຊ້ນີ້</button>
                </form>
                <?php endif; ?>
                
                <a href="admin.php" class="back-link">← ກັບໄປຫນ້າ User Management</a>
            <?php else: ?>
                <?php echo $message; ?>
                <p style="text-align: center; color: #666;">ກຳລັງນຳທ່ານກັບໄປໜ້າ User Management...</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
