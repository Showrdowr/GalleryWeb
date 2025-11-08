<?php
// เริ่มต้น session
session_start();
include '../db.php'; // นำเข้าไฟล์เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามีกาารส่ง fanart_id มาหรือไม่
if (!isset($_GET['id'])) {
    echo "ไม่พบแฟนอาร์ตที่ต้องการแก้ไข";
    exit();
}

$fanart_id = $_GET['id'];

// ดึงข้อมูลแฟนอาร์ตที่ต้องการแก้ไข
$stmt = $conn->prepare("SELECT * FROM fanart WHERE fanart_id = ?");
$stmt->execute([$fanart_id]);
$fanart = $stmt->fetch();

// ตรวจสอบว่าพบแฟนอาร์ตหรือไม่
if (!$fanart) {
    echo "ไม่พบแฟนอาร์ตที่ต้องการแก้ไข";
    exit();
}

// ถ้าผู้ใช้ส่งข้อมูลเพื่อแก้ไข
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];

    // จัดการกับการอัพโหลดรูปภาพใหม่
    $image = $fanart['image']; // ใช้รูปภาพเดิมถ้าไม่มีการอัปโหลดใหม่
    if (!empty($_FILES['image']['name'])) {
        $image = basename($_FILES['image']['name']);
        $target_image_path = "../images/" . $image;

        // ตรวจสอบการอัปโหลดภาพ
        if (!move_uploaded_file($_FILES['image']['tmp_name'], $target_image_path)) {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการอัปโหลดภาพ";
            header('Location: manage_my_art.php');
            exit();
        }
    }

    // อัปเดตข้อมูลในฐานข้อมูล
    try {
        $stmt = $conn->prepare("UPDATE fanart SET title = ?, description = ?, image = ? WHERE fanart_id = ?");
        if ($stmt->execute([$title, $description, $image, $fanart_id])) {
            $_SESSION['success_message'] = "แก้ไขข้อมูลแฟนอาร์ตสำเร็จ";
            header('Location: manage_my_art.php');
            exit();

        } else {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการแก้ไขข้อมูลแฟนอาร์ต";
            
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Fan Art</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<?php include 'user_header.php'; // ตรวจสอบเส้นทางที่ถูกต้อง ?>
<div class="container mt-5">
    <h2 class="text-center">Edit Fan Art</h2>

    <!-- แสดงข้อความสำเร็จและข้อผิดพลาด -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" class="form-control" id="title" name="title"
                   value="<?php echo htmlspecialchars($fanart['title']); ?>" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" required><?php echo htmlspecialchars($fanart['description']); ?></textarea>
        </div>
        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" id="image" name="image">
            <?php if ($fanart['image']): ?>
                <img src="../images/<?php echo htmlspecialchars($fanart['image']); ?>" alt="Current Image" width="100" class="mt-2">
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Save changes</button>
        <a href="manage_my_art.php" class="btn btn-secondary">Cancel</a> <!-- ปรับลิงก์ที่นี่ -->
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
