<?php 
    session_start();
    include ('../system/server.php');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Rider</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body class="bg-success bg-opacity-25 d-flex justify-content-center align-items-center vh-100" style="background-image: url('../image/bg-web-rider.png');">

    <div class="p-4 bg-white border rounded shadow" style="width: 100%; max-width: 400px;" >
        <div class="text-center mb-3">
                <h3 class="fw-bold text-primary">SRTC Food Delivery</h3>
                <a href="../index.php">
                    <img src="../image/Logo.jpg" alt="Logo" class="img-fluid rounded-circle w-25">
                </a>
            </div>
        <h2 class="text-center mb-4">เข้าสู่ระบบ ผู้ส่งอาหาร</h2>
        <p class="text-muted text-center">โปรดเข้าสู่ระบบด้วยบัญชีของคุณ</p>
        <?php if(isset($_SESSION['error'])) :?>
            <div class="alert alert-danger text-center">
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <?php if(isset($_SESSION['success'])) :?>
            <div class="alert alert-success text-center">
                <?= $_SESSION['success']; ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <form action="login-register-db.php" method="post">
            <div class="mb-3">
                <input type="usnername" class="form-control" name="username" placeholder="ชื่อผู้ใช้" required>
            </div>
            <div class="mb-3">
                <input type="password" class="form-control" name="password" placeholder="รหัสผ่าน" required>
            </div>
            <button type="submit" class="btn btn-primary w-100" name="login" >เข้าสู่ระบบ</button>
                <div class="mt-3 text-center">
            <p>ยังไม่มีบัญชี ใช่มั้ย? <a href="register.php">ลงทะเบียน</a></p>
            </div>
        </form>
    </div>

<script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>