<?php
// เริ่มต้น session และตรวจสอบการเข้าถึง
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'Admin') {
    header('Location: ../index.php');
    exit();
}

$adminUsername = isset($_SESSION['username']) ? $_SESSION['username'] : 'Admin';

// ดึงจำนวนแฟนอาร์ตและผู้ใช้ทั้งหมด
$stmt = $conn->query("SELECT COUNT(*) as total_fanart FROM fanart");
$total_fanart = $stmt->fetch()['total_fanart'];

$stmt = $conn->query("SELECT COUNT(*) as total_users FROM users");
$total_users = $stmt->fetch()['total_users'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            background: #f4f4f9;
            font-family: 'Poppins', sans-serif;
        }

        .navbar {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            color: #ffcc33;
        }

        .navbar-brand:hover {
            color: #f02f2f;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card-header {
            font-size: 1.2rem;
            font-weight: bold;
        }

        .card-title {
            font-size: 2rem;
            margin: 0;
        }

        .btn-danger {
            background-color: #f02f2f;
            border-color: #f02f2f;
            transition: background-color 0.3s, border-color 0.3s;
        }

        .btn-danger:hover {
            background-color: #ff4747;
            border-color: #ff4747;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">Admin Dashboard</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="../index.php">Home</a> <!-- เก็บลิงก์ Home ไว้ -->
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="manage_fanart.php">Manage Fan Art</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="manage_users.php">Manage Users</a>
                </li>
                <li class="nav-item">
                    <span class="nav-link text-white">Welcome, <?= htmlspecialchars($adminUsername) ?></span>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-danger text-white ms-2" href="../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    
    <div class="container my-5">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-header">Total Fan Art</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($total_fanart) ?></h5>
                        <p class="card-text">Total number of fan art submissions.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-header">Total Users</div>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($total_users) ?></h5>
                        <p class="card-text">Total registered users.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
