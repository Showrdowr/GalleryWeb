<?php
// ตรวจสอบว่ามีการเริ่ม session หรือยัง
if (session_status() === PHP_SESSION_NONE) {
    session_start(); // เริ่ม session ถ้ายังไม่มีการเริ่ม
}

// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบหรือไม่
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] != 'User') {
    header('Location: index.php'); // เปลี่ยนเส้นทางไปยังหน้า index หากไม่ใช่ User
    exit();
}

// เชื่อมต่อฐานข้อมูล
include '../db.php'; // เชื่อมต่อฐานข้อมูล

// ดึงข้อมูลแฟนอาร์ตที่ผู้ใช้ได้อัปโหลด
$userId = $_SESSION['user_id']; // ใช้ user_id เพื่อดึงข้อมูลที่เกี่ยวข้อง
$stmt = $conn->prepare("SELECT * FROM fanart WHERE user_id = ?");
$stmt->execute([$userId]);
$fanartList = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage My Art</title>
    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">

</head>
<body>
<?php 
// ตรวจสอบเส้นทางที่ถูกต้องสำหรับ user_header.php
include 'user_header.php'; // ปรับเส้นทางให้ถูกต้อง
?>

<!-- เนื้อหาหลักของ Manage My Art -->
<div class="container mt-5">
    <h1>Your picture Art </h1>

    <div class="mt-4">
        <div class="row">
            <?php if ($fanartList): ?>
                <?php foreach ($fanartList as $art): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="../images/<?= htmlspecialchars($art['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($art['title']) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($art['title']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($art['description']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>You have not uploaded any fan art yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../partials/footer.php'; // เรียกใช้ส่วนท้ายมารวม ?>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
