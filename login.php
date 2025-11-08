<?php
session_start();
include 'db.php'; // เชื่อมต่อฐานข้อมูล

function authenticateUser($conn, $username, $password) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    // ตรวจสอบรหัสผ่าน
    if ($user && password_verify($password, $user['password_hash'])) {
        return $user;
    }
    return null;
}

// การเข้าสู่ระบบ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    $user = authenticateUser($conn, $username, $password);
    
    if ($user) {
        // ตั้งค่าข้อมูลผู้ใช้ใน session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // เปลี่ยนเส้นทางไปยัง Dashboard ตามบทบาท
        $redirectLocation = $user['role'] == 'Admin' ? './admin/admin_dashboard.php' : './user/user_dashboard.php';
        header("Location: $redirectLocation");
        exit();
    } else {
        $error = "ข้อมูลเข้าสู่ระบบไม่ถูกต้อง"; // ข้อความเมื่อเข้าสู่ระบบไม่สำเร็จ
    }
}

// ตรวจสอบว่าผู้ใช้ล็อกอินอยู่แล้วหรือไม่
if (isset($_SESSION['user_id'])) {
    $redirectLocation = $_SESSION['role'] == 'Admin' ? './admin/admin_dashboard.php' : './user/user_dashboard.php';
    header("Location: $redirectLocation");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php include './partials/header.php'; // เรียกใช้ส่วนหัว ?> 
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Styles for the login form */
        body {
            font-family: 'Poppins', sans-serif; /* ใช้ฟอนต์ Poppins */ 
            background-color: #a3fffa; /* สีครีม */
            display: flex;
            flex-direction: column;
            min-height: 119vh; /* ให้ body มีความสูงอย่างน้อยเท่ากับ viewport */
        }
        .login {
            overflow: hidden;
            background-color: white;
            padding: 40px 30px;
            border-radius: 10px;
            width: 400px;
            margin: auto; /* จัดกึ่งกลาง */
            margin-top: auto;
            transform: translate(-50%, -50%);
        }
        .login::before, .login::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 40%;
            z-index: -1;
        }
        .login::before {
            left: 40%;
            bottom: -130%;
            background-color: rgba(69, 105, 144, 0.15);
            animation: wawes 6s infinite linear;
        }
        .login::after {
            left: 35%;
            bottom: -125%;
            background-color: rgba(2, 128, 144, 0.2);
            animation: wawes 7s infinite;
        }
        @keyframes wawes {
            from { transform: rotate(0); }
            to { transform: rotate(360deg); }
        }
        .login > input {
            display: block;
            border-radius: 5px;
            font-size: 16px;
            background: white;
            width: 100%;
            border: 0;
            padding: 10px 10px;
            margin: 15px 0;
        }
        .login > button,
        .login > a {
            display: inline-block;
            width: 48%; /* ปรับขนาดปุ่มให้เล็กลงเพื่อให้ทั้งสองปุ่มอยู่ในบรรทัดเดียวกัน */
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
            color: white;
            padding: 10px 0;
            border-radius: 5px;
        }
        .login > .btn-primary {
            background-color: rgba(244, 91, 105, 1);
        }
        .login > .btn-secondary {
            background-color: #6c757d;
        }
        .login > a:hover,
        .login > button:hover {
            background-color: rgba(233, 75, 89, 1);
        }
    </style>
</head>
<body>
    <div class="login">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        <form method="POST" action="login.php">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn btn-primary">Login</button>
            <a href="register.php" class="btn btn-secondary">Register</a> <!-- ปุ่ม Register -->
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Footer Section -->
    <footer>
        <?php include './partials/footer.php'; ?>
    </footer>
</body>
</html>
