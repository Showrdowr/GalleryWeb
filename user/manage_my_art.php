<?php
// เริ่มต้น session
session_start();  
// include database connection from db.php 
include '../db.php';  
include 'user_header.php'; 

// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบหรือไม่
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// ดึง user_id ของผู้ใช้ที่เข้าสู่ระบบ
$user_id = $_SESSION['user_id'];

// ตรวจสอบว่ามีข้อความสำเร็จใน session หรือไม่   
if (isset($_SESSION['success_message'])) {     
    echo "<div class='alert alert-success'>" . $_SESSION['success_message'] . "</div>";     
    // ลบข้อความหลังจากแสดง     
    unset($_SESSION['success_message']); 
}  

// ตรวจสอบว่ามีการส่งค้นหาหรือไม่ 
$searchQuery = ""; 
if (isset($_GET['search'])) {     
    $searchQuery = $_GET['search'];     
    // ดึงข้อมูลแฟนอาร์ตของผู้ใช้โดยกรองตามคำค้นหาและจัดเรียงตามวันที่
    $sql = "SELECT * FROM fanart WHERE user_id = ? AND title LIKE ? ORDER BY upload_date DESC";     
    $stmt = $conn->prepare($sql);     
    $stmt->execute([$user_id, "%$searchQuery%"]);     
    $result = $stmt; 
} else {     
    // ดึงข้อมูลแฟนอาร์ตทั้งหมดของผู้ใช้และจัดเรียงตามวันที่
    $sql = "SELECT * FROM fanart WHERE user_id = ? ORDER BY upload_date DESC";     
    $stmt = $conn->prepare($sql);     
    $stmt->execute([$user_id]);     
    $result = $stmt; 
} 
?>

<!DOCTYPE html>
<html lang="th">  
<head>     
    <meta charset="UTF-8">     
    <meta name="viewport" content="width=device-width, initial-scale=1.0">     
    <title>Manage Fan Art</title>     
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">  
    <link rel="stylesheet" href="../css/styles.css">   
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
        /* กำหนดความกว้างของคอลัมน์ Description และ Actions */     
        .description-column {         
            width: 35%;         
        }      
        .actions-column {         
            width: 15%;         
        }     
    </style> 
</head>  

<body>      
    <div class="container mt-4">         
        <h1 class="text-center">Manage Fan Art</h1>          
        <!-- ฟอร์มค้นหา -->         
        <form method="GET" action="" class="mb-4">             
            <div class="input-group">                 
                <input type="text" name="search" class="form-control" placeholder="Search by title"                     
                value="<?= htmlspecialchars($searchQuery) ?>">                 
                <button type="submit" class="btn btn-primary">Search</button>             
            </div>         
        </form>          
        <table class="table table-bordered">             
            <thead>                 
                <tr>                     
                    <th>fanart_id</th>                     
                    <th>Title</th>                     
                    <th class="description-column">Description</th>                     
                    <th>Image</th>                     
                    <th>Upload Date</th>                       
                    <th class="actions-column">Actions</th>                 
                </tr>             
            </thead>             
            <tbody>                 
                <?php while ($row = $result->fetch()): ?>                 
                <tr>                     
                    <td><?php echo $row['fanart_id']; ?></td>                     
                    <td><?php echo htmlspecialchars($row['title']); ?></td>                     
                    <td><?php echo htmlspecialchars($row['description']); ?></td>                     
                    <td>                         
                        <?php if ($row['image']): ?>                         
                        <img src="../images/<?php echo htmlspecialchars($row['image']); ?>" width="50">                         
                        <?php endif; ?>                     
                    </td>                     
                    <td><?php echo htmlspecialchars($row['upload_date']); ?></td>                     
                    <td>                         
                        <a href="edit_fanart.php?id=<?php echo $row['fanart_id']; ?>" class="btn btn-warning">Edit</a>                         
                        <a href="delete_fanart.php?id=<?php echo $row['fanart_id']; ?>" class="btn btn-danger"                             
                        onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบ?')">Delete</a>                     
                    </td>                 
                </tr>                 
                <?php endwhile; ?>             
            </tbody>         
        </table>     
    </div>      

    <?php     
    include '../partials/footer.php'; // เรียกใช้ส่วนท้ายมารวม     
    ?>     
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> 
</body>  
</html>
