<?php
include '../db.php'; // นำเข้าไฟล์เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามีการลบแฟนอาร์ตหรือไม่
if (isset($_GET['delete'])) {
    $fanart_id = $_GET['delete'];

    // เตรียมคำสั่ง SQL เพื่อดึงข้อมูลแฟนอาร์ตที่ต้องการลบ
    $stmt = $conn->prepare("SELECT image FROM fanart WHERE fanart_id = ?");
    $stmt->execute([$fanart_id]);
    
    // ตรวจสอบว่าพบแฟนอาร์ตหรือไม่
    if ($fanart = $stmt->fetch()) {
        // ดึงชื่อไฟล์ภาพ
        $image_path = '../images/' . $fanart['image'];

        // ลบแฟนอาร์ตจากฐานข้อมูล
        $delete_stmt = $conn->prepare("DELETE FROM fanart WHERE fanart_id = ?");
        if ($delete_stmt->execute([$fanart_id])) {
            // ลบไฟล์ภาพถ้ามีอยู่ในระบบ
            if (file_exists($image_path)) {
                unlink($image_path); // ลบไฟล์ภาพ
            }
            $_SESSION['success_message'] = "ลบแฟนอาร์ตสำเร็จ";
        } else {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบแฟนอาร์ต";
        }
    } else {
        $_SESSION['error_message'] = "ไม่พบแฟนอาร์ตที่ต้องการลบ";
    }
}

// ตรวจสอบว่ามีการค้นหาหรือไม่
$search = '';
if (isset($_POST['search'])) {
    $search = $_POST['search'];
}

// ดึงข้อมูลแฟนอาร์ตทั้งหมด หรือแฟนอาร์ตตามคำค้น
if ($search) {
    $stmt = $conn->prepare("SELECT * FROM fanart WHERE title LIKE ? OR username LIKE ?");
    $stmt->execute(['%' . $search . '%', '%' . $search . '%']);
} else {
    $stmt = $conn->prepare("SELECT * FROM fanart");
    $stmt->execute();
}

$fanarts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Fan Art</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/cssAdmin.css">

  
<body>
<?php include 'admin_header.php'; ?>
<div class="container mt-5">
    <h2 class="text-center">Manage Fan Art</h2>

    <!-- ฟอร์มค้นหา -->
    <form method="POST" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="ค้นหา รูป หรือชื่อผู้ใช้..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">ค้นหา</button>
        </div>
    </form>

    <!-- แสดงข้อความสำเร็จหรือข้อผิดพลาด -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php elseif (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <table class="table">
        <thead>
            <tr>
                <th>Image</th>
                <th>ID</th>
                <th>Username</th> <!-- เพิ่มคอลัมน์สำหรับชื่อผู้ใช้ -->
                <th>Title</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($fanarts as $fanart): ?>
                <tr>
                    <td>
                        <img src="../images/<?php echo htmlspecialchars($fanart['image']); ?>" alt="Fan Art" width="150">
                    </td>
                    <td><?php echo htmlspecialchars($fanart['fanart_id']); ?></td>
                    <td><?php echo htmlspecialchars($fanart['username']); ?></td> <!-- แสดงชื่อผู้ใช้ -->
                    <td><?php echo htmlspecialchars($fanart['title']); ?></td>
                    <td><?php echo htmlspecialchars($fanart['description']); ?></td>
                    <td>
                        <a href="manage_fanart.php?delete=<?php echo htmlspecialchars($fanart['fanart_id']); ?>" class="btn btn-danger" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบแฟนอาร์ตนี้?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../partials/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
