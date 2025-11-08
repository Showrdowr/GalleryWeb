<?php
// ตรวจสอบว่าผู้ใช้ล็อกอินหรือไม่
$isLoggedIn = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-book Shop</title>
    <!-- Bootstrap 5.3.2 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- เชื่อมโยงไปยัง style.css -->
    <link rel="stylesheet" href="css/style.css">
    <!-- เพิ่มไอคอน Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        .navbar {
            background-color: #FFF8E7 !important; /* เปลี่ยนสีของ navbar เป็นสีครีม */
        }
        .navbar-nav .nav-link:hover {
            background-color: rgba(244, 91, 105, 0.1); /* สีพื้นหลังเมื่อเลื่อนเมาส์ */
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Home</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="about_us.php">เกี่ยวกับเรา</a>
                </li>
            </ul>
            <form class="d-flex ms-2" action="index.php" method="GET" style="width: 400px;">
                <input class="form-control me-2" type="search" name="search" placeholder="ค้นหา" aria-label="Search" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                <button class="btn btn-outline-primary" type="submit">ค้นหา</button>
            </form>
            <ul class="navbar-nav ms-4">
                <?php if ($isLoggedIn): // ตรวจสอบว่าผู้ใช้ล็อกอินอยู่ ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-success ms-2" href="user_dashboard.php">
                            <i class="bi bi-person-circle"></i> <!-- ใช้ไอคอนบัญชี -->
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger ms-2" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-outline-success ms-2" href="login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
