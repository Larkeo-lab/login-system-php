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

// ดึงข้อมูล roles จากฐานข้อมูล
$roles_query = "SELECT rid, name FROM roles ORDER BY rid";
$roles_result = $conn->query($roles_query);

// ดึงข้อมูลผู้ใช้
$user_stmt = $conn->prepare("SELECT uid, fullName, username, email, tel, role FROM users WHERE uid = ?");
$user_stmt->bind_param("i", $user_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();

if ($user_result->num_rows === 0) {
    header('Location: admin.php');
    exit();
}

$user_data = $user_result->fetch_assoc();
$user_stmt->close();

// ตรวจสอบว่ามีการส่งฟอร์มมาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
    $role = isset($_POST['role']) ? intval($_POST['role']) : 0;
    
    // ตรวจสอบข้อมูลที่จำเป็น
    if (empty($fullName) || empty($username) || empty($role)) {
        $message = '<div class="error">❌ ກະລຸນາປ້ອນຂໍ້ມູນທີ່ຈຳເປັນໃຫ້ຄົບ (ຊື່, username, role)</div>';
    } else {
        // ตรวจสอบว่า username ซ้ำกับคนอื่นหรือไม่ (ไม่นับตัวเอง)
        $check_stmt = $conn->prepare("SELECT uid FROM users WHERE username = ? AND uid != ?");
        $check_stmt->bind_param("si", $username, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = '<div class="error">❌ Username ນີ້ມີຜູ້ໃຊ້ແລ້ວ ກະລຸນາເລືອກ username ອື່ນ</div>';
        } else {
            // อัพเดทข้อมูล
            if (!empty($password)) {
                // ถ้ามีการเปลี่ยนรหัสผ่าน
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE users SET fullName = ?, username = ?, passoword = ?, email = ?, tel = ?, role = ? WHERE uid = ?");
                $update_stmt->bind_param("sssssii", $fullName, $username, $password_hash, $email, $tel, $role, $user_id);
            } else {
                // ไม่เปลี่ยนรหัสผ่าน
                $update_stmt = $conn->prepare("UPDATE users SET fullName = ?, username = ?, email = ?, tel = ?, role = ? WHERE uid = ?");
                $update_stmt->bind_param("ssssii", $fullName, $username, $email, $tel, $role, $user_id);
            }
            
            if ($update_stmt->execute()) {
                $success = true;
                $message = '<div class="success">✅ ອັບເດດຂໍ້ມູນສຳເລັດ!</div>';
                // ดึงข้อมูลใหม่หลังอัพเดท
                $user_stmt = $conn->prepare("SELECT uid, fullName, username, email, tel, role FROM users WHERE uid = ?");
                $user_stmt->bind_param("i", $user_id);
                $user_stmt->execute();
                $user_result = $user_stmt->get_result();
                $user_data = $user_result->fetch_assoc();
                $user_stmt->close();
            } else {
                $message = '<div class="error">❌ ເກີດຂໍ້ຜິດພາດໃນການອັບເດດ: ' . $conn->error . '</div>';
            }
            
            $update_stmt->close();
        }
        
        $check_stmt->close();
    }
}

// รีเซ็ต roles result pointer
$roles_result = $conn->query($roles_query);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        .required {
            color: #dc3545;
        }
        input[type="text"],
        input[type="password"],
        input[type="email"],
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        input[type="text"]:focus,
        input[type="password"]:focus,
        input[type="email"]:focus,
        select:focus {
            outline: none;
            border-color: #667eea;
        }
        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: transform 0.2s;
            margin-bottom: 10px;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .btn-secondary {
            background: #6c757d;
        }
        .btn-secondary:hover {
            background: #5a6268;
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
        .user-id-badge {
            background: #f8f9fa;
            color: #333;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✏️ ແກ້ໄຂຂໍ້ມູນຜູ້ໃຊ້</h1>
            <p>ອັບເດດຂໍ້ມູນຜູ້ໃຊ້ໃນລະບົບ</p>
        </div>
        
        <div class="content">
            <div class="user-id-badge">
                👤 User ID: <?php echo htmlspecialchars($user_data['uid']); ?>
            </div>
            
            <?php echo $message; ?>
            
            <form method="POST">
                <div class="form-group">
                    <label for="fullName">
                        ຊື່ເຕັມ (Full Name): <span class="required">*</span>
                    </label>
                    <input type="text" id="fullName" name="fullName" required 
                           value="<?php echo htmlspecialchars($user_data['fullName']); ?>"
                           placeholder="ປ້ອນຊື່ເຕັມ" maxlength="30">
                </div>
                
                <div class="form-group">
                    <label for="username">
                        Username: <span class="required">*</span>
                    </label>
                    <input type="text" id="username" name="username" required
                           value="<?php echo htmlspecialchars($user_data['username']); ?>"
                           placeholder="ປ້ອນ username ສຳລັບ login" maxlength="20">
                </div>
                
                <div class="form-group">
                    <label for="password">
                        Password ໃໝ່:
                    </label>
                    <input type="password" id="password" name="password"
                           placeholder="ປ້ອນ password ໃໝ່ (ປ່ອຍວ່າງຖ້າບໍ່ຕ້ອງການປ່ຽນ)">
                    <div class="info-text">ປ່ອຍວ່າງໄວ້ຖ້າບໍ່ຕ້ອງການປ່ຽນ password. Password ຈະຖືກເຂົ້າລະຫັດແບບ hash ອັດຕະໂນມັດ</div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" 
                           value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>"
                           placeholder="ປ້ອນ email (ບໍ່ບັງຄັບ)" maxlength="50">
                </div>
                
                <div class="form-group">
                    <label for="tel">ເບີໂທລະສັບ (Tel):</label>
                    <input type="text" id="tel" name="tel" 
                           value="<?php echo htmlspecialchars($user_data['tel'] ?? ''); ?>"
                           placeholder="ປ້ອນເບີໂທ (ບໍ່ບັງຄັບ)" maxlength="15">
                </div>
                
                <div class="form-group">
                    <label for="role">
                        ບົດບາດ (Role): <span class="required">*</span>
                    </label>
                    <select id="role" name="role" required>
                        <option value="">-- ເລືອກບົດບາດ --</option>
                        <?php 
                        if ($roles_result && $roles_result->num_rows > 0) {
                            while($role_row = $roles_result->fetch_assoc()) {
                                $selected = ($role_row['rid'] == $user_data['role']) ? 'selected' : '';
                                echo '<option value="' . $role_row['rid'] . '" ' . $selected . '>' . 
                                     htmlspecialchars($role_row['name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit" class="btn">💾 ບັນທຶກການແກ້ໄຂ</button>
            </form>
            
            <a href="admin.php" class="back-link">← ກັບໄປຫນ້າ User Management</a>
        </div>
    </div>
</body>
</html>
