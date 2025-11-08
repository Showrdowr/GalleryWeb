<?php
// นำเข้าไฟล์ admin_header.php
include 'admin_header.php';
?>
<link rel="stylesheet" href="css/cssAdmin.css">



<div class="container mt-4">
    <h2 class="text-center mb-4">Admin Dashboard</h2>
    <div class="row">
        <!-- จัดการแฟนอาร์ต -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Manage Fan Art</h5>
                    <p class="card-text">ตรวจสอบและจัดการภาพแฟนอาร์ตที่ผู้ใช้อัปโหลด</p>
                    <a href="manage_fanart.php" class="btn btn-primary">Go</a>
                </div>
            </div>
        </div>

        <!-- จัดการผู้ใช้งาน -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Manage Users</h5>
                    <p class="card-text">จัดการข้อมูลผู้ใช้งานในระบบ</p>
                    <a href="manage_users.php" class="btn btn-primary">Go</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include '../partials/footer.php';
?>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
