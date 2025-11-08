<?php
// เริ่มต้น session
session_start();
include '../db.php'; // นำเข้าไฟล์เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบหรือไม่
if (!isset($_SESSION['user_id'])) {
    echo "คุณต้องเข้าสู่ระบบเพื่ออัปโหลดแฟนอาร์ต";
    exit();
}

// รับค่า user_id และ username จาก session
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// ตรวจสอบการส่งข้อมูล
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $image = basename($_FILES['image']['name']);
    $target_image_path = "../images/" . $image;

    // อัปโหลดรูปภาพ
    if (move_uploaded_file($_FILES['image']['tmp_name'], $target_image_path)) {
        // บันทึกข้อมูลแฟนอาร์ตในฐานข้อมูล
        $stmt = $conn->prepare("INSERT INTO fanart (title, description, image, user_id, username) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $image, $user_id, $username])) {
            $_SESSION['success_message'] = "อัปโหลดแฟนอาร์ตสำเร็จ";
        } else {
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการบันทึกแฟนอาร์ต";
        }
    } else {
        $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการอัปโหลดภาพ";
    }

    // กลับไปที่หน้าอัปโหลดแฟนอาร์ต
    header('Location: upload_fanart.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Fan Art</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        html, body {
            height: 100%;
        }
        body {
            display: flex;
            flex-direction: column;
        }
        .container {
            flex: 1; /* ให้เนื้อหาขยายเต็มที่ */
        }
        footer {
            background-color: #f8f9fa; /* สีพื้นหลังของ footer */
            padding: 1rem; /* ระยะห่างภายใน footer */
        }
    </style>
</head>
<body>
<?php 
// ตรวจสอบเส้นทางที่ถูกต้องสำหรับ user_header.php
include 'user_header.php'; // ปรับเส้นทางให้ถูกต้อง
?>
    <div class="container mt-5">
        <h2 class="text-center">Upload Fan Art</h2>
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
                <input type="text" class="form-control" id="title" name="title" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" required></textarea>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">Image</label>
                <input type="file" class="form-control" id="image" name="image" required>
            </div>
            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php include '../partials/footer.php'; // เรียกใช้ส่วนท้ายมารวม ?>
</html>
