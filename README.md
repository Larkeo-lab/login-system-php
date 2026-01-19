# 🔐 Login System - PHP + MySQL

ລະບົບ Login ດ້ວຍ PHP ແລະ MySQL Database พ້ອມ Password Hashing

## 📋 ຂັ້ນຕອນການຕິດຕັ້ງ

### 1. ສ້າງຖານຂໍ້ມູນ
ເປີດ phpMyAdmin ແລ້ວສ້າງຖານຂໍ້ມູນຊື່ `php-login-system`

```sql
CREATE DATABASE `php-login-system` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. ສ້າງຕາຕະລາງ

```sql
-- ຕາຕະລາງ roles
CREATE TABLE roles (
    rid INT(1) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    description VARCHAR(255),
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    modified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ຕາຕະລາງ users
CREATE TABLE users (
    uid INT(4) AUTO_INCREMENT PRIMARY KEY,
    fullName VARCHAR(30) NOT NULL,
    username VARCHAR(20) NOT NULL,
    passoword CHAR(64) NOT NULL,
    email VARCHAR(50),
    tel CHAR(15),
    role INT(1) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    modified_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT FK_UserRole FOREIGN KEY (role) REFERENCES roles(rid)
);
```

### 3. ເພີ່ມຂໍ້ມູນ Roles
Import ໄຟລ໌ `insert_roles.sql` ຫຼື run SQL:

```sql
INSERT INTO roles (name, description) VALUES
('USER', 'ຜູ້ໃຊ້ທົ່ວໄປ - ມີສິດຈຳກັດ'),
('ADMIN', 'ຜູ້ດູແລລະບົບ - ມີສິດທັງໝົດ');
```

### 4. ກຳນົດຄ່າການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
ກວດສອບໄຟລ໌ `db.php`:

```php
$dbhostname = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "php-login-system";
$dbport = "3306";
```

## 🚀 ວິທີໃຊ້ງານ

### ສ້າງຜູ້ໃຊ້ໃໝ່
1. ເປີດ: `http://localhost/login-system/create_user.php`
2. ປ້ອນຂໍ້ມູນ:
   - ຊື່ເຕັມ (Full Name)
   - Username
   - Password (ຈະຖືກ hash ອັດຕະໂນມັດ)
   - Email (ບໍ່ບັງຄັບ)
   - ເບີໂທ (ບໍ່ບັງຄັບ)
   - Role (ເລືອກບົດບາດ)
3. ກົດ "ສ້າງຜູ້ໃຊ້"

### Login
1. ເປີດ: `http://localhost/login-system/`
2. ປ້ອນ Username ແລະ Password
3. ເຂົ້າສູ່ລະບົບ

### Dashboard
ຫຼັງຈາກ Login ສຳເລັດ ຈະເຫັນຂໍ້ມູນ:
- ຊື່ເຕັມ
- Username
- ບົດບາດ (Role)
- ເວລາ Login
- ໄລຍະເວລາ Session

## 📁 ໂຄງສ້າງໄຟລ໌

```
/login-system
├── index.php           # ໜ້າ Login
├── login.php           # ກວດສອບ username/password
├── dashboard.php       # ໜ້າຫຼັງ Login
├── logout.php          # ອອກຈາກລະບົບ
├── create_user.php     # ສ້າງຜູ້ໃຊ້ໃໝ່
├── db.php              # ການເຊື່ອມຕໍ່ຖານຂໍ້ມູນ
├── insert_roles.sql    # SQL ສຳລັບ insert roles
└── .htpasswd           # (ບໍ່ໃຊ້ແລ້ວ - ຖືກແທນດ້ວຍ MySQL)
```

## 🔒 ຄວາມປອດໄພ

- ✅ **Password Hashing**: ໃຊ້ `password_hash()` ເຂົ້າລະຫັດ password ດ້ວຍ bcrypt
- ✅ **Password Verification**: ໃຊ້ `password_verify()` ຕວວສອບ password
- ✅ **Prepared Statements**: ປ້ອງກັນ SQL Injection
- ✅ **Session Management**: ຈັດການສະຖານະ Login ດ້ວຍ Session
- ✅ **Access Control**: ປ້ອງກັນການເຂົ້າເຖິງໂດຍກົງໂດຍບໍ່ Login

## 📝 ຫມາຍເຫດ

1. Password ທຸກຕົວຈະຖືກ hash ດ້ວຍ `PASSWORD_DEFAULT` (bcrypt)
2. ຕາຕະລາງ users ມີ field ຊື່ `passoword` (ບໍ່ແມ່ນ password) ຕາມ schema ທີ່ກຳນົດ
3. ຕ້ອງສ້າງ roles ກ່ອນຈຶ່ງຈະສ້າງ users ໄດ້
4. Username ບໍ່ສາມາດຊ້ຳກັນໄດ້

## ✨ ຄວາມສາມາດ

- [x] Login ດ້ວຍ username/password
- [x] ອ່ານຂໍ້ມູນຜູ້ໃຊ້ຈາກຖານຂໍ້ມູນ MySQL
- [x] Password ຖືກເຂົ້າລະຫັດດ້ວຍ hash
- [x] ໃຊ້ Session ຈຳສະຖານະ Login
- [x] ຜູ້ທີ່ບໍ່ Login ບໍ່ສາມາດເຂົ້າ dashboard
- [x] ມີລະບົບ Logout
- [x] ສະແດງຂໍ້ມູນຜູ້ໃຊ້ເຕັມຮູບແບບ
- [x] ສ້າງຜູ້ໃຊ້ໃໝ່ຜ່ານຟອມ

---

พัฒนาโดย: Web Application Development Course
