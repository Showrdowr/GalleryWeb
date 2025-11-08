<?php
// เริ่มต้น session
session_start();

// นำเข้าไฟล์เชื่อมต่อกับฐานข้อมูล
include '../db.php';

// ตรวจสอบว่ามีการส่ง ID ของแฟนอาร์ตมาหรือไม่
if (isset($_GET['id'])) {
    $fanart_id = $_GET['id'];

    // เตรียมคำสั่ง SQL เพื่อดึงข้อมูลแฟนอาร์ตที่ต้องการลบ
    $sql = "SELECT image FROM fanart WHERE fanart_id = :fanart_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['fanart_id' => $fanart_id]);
    
    // ตรวจสอบว่าพบแฟนอาร์ตหรือไม่
    if ($fanart = $stmt->fetch()) {
        // ดึงชื่อไฟล์ภาพ
        $image_path = '../images/' . $fanart['image'];

        // ลบแฟนอาร์ตจากฐานข้อมูล
        $delete_sql = "DELETE FROM fanart WHERE fanart_id = :fanart_id";
        $delete_stmt = $conn->prepare($delete_sql);
        
        if ($delete_stmt->execute(['fanart_id' => $fanart_id])) {
            // ลบไฟล์ภาพถ้ามีอยู่ในระบบ
            if (file_exists($image_path)) {
                unlink($image_path); // ลบไฟล์ภาพ
            }
            // ลบสำเร็จ เก็บข้อความสำเร็จใน session
            $_SESSION['success_message'] = "แฟนอาร์ตถูกลบเรียบร้อยแล้ว";
            header('Location: manage_my_art.php');
            exit();
        } else {
            // ลบไม่สำเร็จ เก็บข้อความผิดพลาดใน session
            $_SESSION['error_message'] = "เกิดข้อผิดพลาดในการลบแฟนอาร์ต";
        }
    } else {
        // ถ้าไม่พบแฟนอาร์ตในฐานข้อมูล
        $_SESSION['error_message'] = "ไม่พบแฟนอาร์ตที่ต้องการลบ";
    }
} else {
    // ถ้าไม่มีการส่ง ID มาจะแจ้งข้อผิดพลาด
    $_SESSION['error_message'] = "ไม่พบแฟนอาร์ตที่ต้องการลบ";
}
?>
