<?php 
    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }
?>
<nav class="navbar navbar-expand-lg none-print">
    <div class="container-fluid">
        <img src="../image/Logo.jpg" alt="Profile" class="logo-img me-2">
        <a class="navbar-brand" href="#">SRTC Food Delivery</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a href="index.php" class="nav-link">หน้าหลัก</a>
                </li>
                <li class="nav-item">
                    <a href="order.php" class="nav-link">คำสั่งซื้อ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cart.php"> 🛒 ตะกร้า (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : '0' ?>)</a>
                </li>
            </ul>

            <div class="dropdown">
                <a class="nav-link dropdown-toggle user-profile" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="../image/<?= $profile ?>" alt="Profile" class="profile-img me-2">
                    <?= $username ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a href="edit-information.php" class="dropdown-item">แก้ไขข้อมูลส่วนตัว</a></li>
                    <li><a class="dropdown-item text-danger" href="index.php?logout=1">ออกจากระบบ</a></li>
                </ul>
            </div> 
        </div>
    </div>
</nav>
