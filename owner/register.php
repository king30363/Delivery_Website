<?php 
    session_start();
    include ('../system/server.php');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SRTC Food Delivery : Restaurant</title>
  <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body class="bg-warning bg-opacity-25 d-flex justify-content-center align-items-center vh-100" style="background-image: url('../image/bg-web-restaurant.png');">

<div class="p-4 bg-white border rounded shadow" style="width: 100%; max-width: 500px;">
    <div class="text-center mb-3">
        <h3 class="fw-bold text-primary">SRTC Food Delivery</h3>
        <img src="../image/Logo.jpg" alt="Logo" class="img-fluid rounded-circle w-25">
    </div>
    <h2 class="text-center mb-4">ลงทะเบียน ผู้ดูแลร้านอาหาร</h2>
    <p class="text-muted text-center">สร้างบัญชีผู้ใช้ของคุณเองที่นี่</p>
    <?php if(isset($_SESSION['errors'])) : ?>
        <div class="alert alert-danger text-center" style="padding: 10px; margin: 0 auto;">
            <?php foreach($_SESSION['errors'] as $error): ?>
                <p><?php echo $error; ?></p>
            <?php endforeach; ?>
            <?php unset($_SESSION['errors']); ?>
        </div>
    <?php endif; ?>
    <form action="login-register-db.php" method="post">
        <div class="mb-3">
            <label for="username" class="form-label">ชื่อผู้ใช้</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="ชื่อผู้ใช้ของคุณ" required>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="name" class="form-label">ชื่อ</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="ใส่ชื่อของคุณ" required>
            </div>
            <div class="col-md-6">
                <label for="lastname" class="form-label">นามสกุล</label>
                <input type="text" class="form-control" id="lastname" name="lastname" placeholder="ใส่นามสกุลของคุณ" required>
            </div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">อีเมล</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="อีเมลของคุณ" required>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="password" class="form-label">รหัสผ่าน</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="รหัสผ่าน" required>
            </div>
            <div class="col-md-6">
                <label for="confirmpassword" class="form-label">ยืนยันรหัสผ่าน</label>
                <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="ยืนยันรหัสผ่าน" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100" name="reg">ลงทะเบียน</button>
        <div class="mt-3 text-center">
            <p>มีบัญชีผู้ใช้แล้ว? <a href="login.php">เข้าสู่ระบบ</a></p>
        </div>
    </form>
</div>

<script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
