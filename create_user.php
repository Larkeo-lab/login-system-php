<?php
require_once 'db.php';

$message = '';
$success = false;

// ดึงข้อมูล roles จากฐานข้อมูล
$roles_query = "SELECT rid, name FROM roles ORDER BY rid";
$roles_result = $conn->query($roles_query);

// ตรวจสอบว่ามีการส่งฟอร์มมาหรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = isset($_POST['fullName']) ? trim($_POST['fullName']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $tel = isset($_POST['tel']) ? trim($_POST['tel']) : '';
    $role = isset($_POST['role']) ? intval($_POST['role']) : 0;
    
    // ตรวจสอบข้อมูลที่จำเป็น
    if (empty($fullName) || empty($username) || empty($password) || empty($role)) {
        $message = '<div class="error">❌ ກະລຸນາປ້ອນຂໍ້ມູນທີ່ຈຳເປັນໃຫ້ຄົບ (ຊື່, username, password, role)</div>';
    } else {
        // ตรวจสอบว่า username ซ้ำหรือไม่
        $check_stmt = $conn->prepare("SELECT uid FROM users WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $message = '<div class="error">❌ Username ນີ້ມີຜູ້ໃຊ້ແລ້ວ ກະລຸນາເລືອກ username ອື່ນ</div>';
        } else {
            // สร้าง password hash
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            
            // บันทึกลงฐานข้อมูล
            $insert_stmt = $conn->prepare("INSERT INTO users (fullName, username, passoword, email, tel, role) VALUES (?, ?, ?, ?, ?, ?)");
            $insert_stmt->bind_param("sssssi", $fullName, $username, $password_hash, $email, $tel, $role);
            
            if ($insert_stmt->execute()) {
                $success = true;
                $message = '<div class="success">✅ ສ້າງຜູ້ໃຊ້ສຳເລັດ! ສາມາດໃຊ້ username: <strong>' . htmlspecialchars($username) . '</strong> ເພື່ອ login ໄດ້ແລ້ວ</div>';
            } else {
                $message = '<div class="error">❌ ເກີດຂໍ້ຜິດພາດໃນການບັນທຶກ: ' . $conn->error . '</div>';
            }
            
            $insert_stmt->close();
        }
        
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ສ້າງຜູ້ໃຊ້ໃໝ່</title>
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
        }
        .btn:hover {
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
            <h1>👤 ສ້າງຜູ້ໃຊ້ໃໝ່</h1>
            <p>ເພີ່ມຜູ້ໃຊ້ເຂົ້າລະບົບ</p>
        </div>
        
        <div class="content">
            <?php echo $message; ?>
            
            <form method="POST" <?php echo $success ? 'style="display:none;"' : ''; ?>>
                <div class="form-group">
                    <label for="fullName">
                        ຊື່ເຕັມ (Full Name): <span class="required">*</span>
                    </label>
                    <input type="text" id="fullName" name="fullName" required 
                           placeholder="ປ້ອນຊື່ເຕັມ" maxlength="30">
                </div>
                
                <div class="form-group">
                    <label for="username">
                        Username: <span class="required">*</span>
                    </label>
                    <input type="text" id="username" name="username" required
                           placeholder="ປ້ອນ username ສຳລັບ login" maxlength="20">
                </div>
                
                <div class="form-group">
                    <label for="password">
                        Password: <span class="required">*</span>
                    </label>
                    <input type="password" id="password" name="password" required
                           placeholder="ປ້ອນ password">
                    <div class="info-text">Password ຈະຖືກເຂົ້າລະຫັດແບບ hash ອັດຕະໂນມັດ</div>
                </div>
                
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" 
                           placeholder="ປ້ອນ email (ບໍ່ບັງຄັບ)" maxlength="50">
                </div>
                
                <div class="form-group">
                    <label for="tel">ເບີໂທລະສັບ (Tel):</label>
                    <input type="text" id="tel" name="tel" 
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
                                echo '<option value="' . $role_row['rid'] . '">' . 
                                     htmlspecialchars($role_row['name']) . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
                
                <button type="submit" class="btn">✅ ສ້າງຜູ້ໃຊ້</button>
            </form>
            
            <?php if ($success): ?>
                <a href="create_user.php" class="btn" style="text-align: center; display: block; text-decoration: none; margin-bottom: 10px;">
                    ➕ ສ້າງຜູ້ໃຊ້ອີກຄົນ
                </a>
            <?php endif; ?>
            
            <a href="index.php" class="back-link">← ກັບໄປໜ້າ Login</a>
        </div>
    </div>
</body>
</html>
