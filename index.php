<?php
include './db.php'; // เชื่อมต่อฐานข้อมูล

// ตรวจสอบว่ามีการค้นหาหรือไม่
$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';

// เตรียมคำสั่ง SQL สำหรับการค้นหา
if ($searchQuery) {
    $stmt = $conn->prepare("SELECT title, image, description, upload_date FROM fanart WHERE title LIKE :search ORDER BY upload_date DESC");
    $stmt->bindValue(':search', '%' . $searchQuery . '%');
} else {
    $stmt = $conn->prepare("SELECT title, image, description, upload_date FROM fanart ORDER BY upload_date DESC LIMIT 10");
}

$stmt->execute();
$fanarts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Webpage Example</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        /* CSS สำหรับทำให้การ์ดมีความสูงคงที่ */
        .card {
            height: 300px; /* กำหนดความสูงของการ์ด */
            display: flex;
            flex-direction: column; /* ทำให้เนื้อหาภายในการ์ดจัดเรียงในแนวตั้ง */
        }
        .card-body {
            flex-grow: 1; /* ทำให้เนื้อหาภายในการ์ดขยายเต็มพื้นที่ */
        }
        /* เพิ่มระยะห่างระหว่างการ์ด */
        #recent-uploads .col-md-4 {
            margin-bottom: 10px; /* ระยะห่างด้านล่าง */
        }
    </style>
    <?php include './partials/header.php'; ?>
</head>
<body>
    <main class="container my-4">
        <section id="recent-uploads">
            <h2>Recent Fan Art Uploads</h2>
            <div class="row g-2"> <!-- ใช้ g-2 เพื่อให้ระยะห่างระหว่างการ์ดน้อยลง -->
                <?php if ($fanarts): ?>
                    <?php foreach ($fanarts as $fanart): ?>
                        <div class="col-md-4"> <!-- ไม่ต้องใช้ mb-2 หรือ mb-4 เพื่อจัดการระยะห่าง -->
                            <div class="card"> 
                                <img src="images/<?= htmlspecialchars($fanart['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($fanart['title']) ?>">
                                <div class="card-body">
                                    <h5 class="card-title"><?= htmlspecialchars($fanart['title']) ?></h5>
                                    <p class="card-text"><?= htmlspecialchars($fanart['description']) ?></p>
                                    <p class="card-text">Uploaded on: <?= date('F j, Y, g:i a', strtotime($fanart['upload_date'])) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>ไม่พบผลลัพธ์สำหรับการค้นหาของคุณ</p>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <footer>
        <?php include './partials/footer.php'; ?>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
