<?php 
    if (!isset($_SESSION['aid'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }
?>
<nav class="navbar navbar-expand-lg none-print">
    <div class="container-fluid">
        <img src="../image/Logo.jpg" alt="Profile" class="logo-img me-2">
        <a class="navbar-brand" href="#">SRTC Food Delivery : ผู้ดูแล</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a href="index.php" class="nav-link">ลูกค้า</a>
            </li>
            <li class="nav-item">
                <a href="rider.php" class="nav-link">ผู้ส่งอาหาร</a>
            </li>
            <li class="nav-item">
                <a href="restaurant.php" class="nav-link">ร้านอาหาร</a>
            </li>
            <li class="nav-item">
                <a href="restaurant-type.php" class="nav-link">ประเภทร้านอาหาร</a>
            </li>
            </ul>

            <div class="dropdown">
                <a class="nav-link dropdown-toggle user-profile" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="../image/<?= $profile ?>" alt="Profile" class="profile-img me-2">
                    <?= $username ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a href="edit-information.php" class="dropdown-item">แก้ไขข้อมูลส่วนตัว</a></li>
                    <li><a href="change-password.php" class="dropdown-item">เปลี่ยนรหัสผ่าน</a></li>
                    <li><a href="upload-profile.php?user_id=<?= $id ?>" class="dropdown-item">เปลี่ยนรูปภาพประจำตัว</a></li>
                    <li><a class="dropdown-item text-danger" href="index.php?logout=1">ออกจากระบบ</a></li>
                </ul>
            </div> 
        </div>
    </div>
</nav>
