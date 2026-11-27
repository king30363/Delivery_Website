<?php 
    session_start();
    include('../system/server.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../system/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../system/custom-style.css">
    <title>SRTC Food Delivery : Admin</title>
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">
    <div class="p-4 bg-white border rounded shadow w-100" style="max-width: 400px;">
        <div class="text-center mb-3">
            <h3 class="fw-bold text-primary">SRTC Food Delivery</h3>
            <a href="../index.php">
                <img src="../image/Logo.jpg" alt="Logo" class="img-fluid rounded-circle w-25">
            </a>
        </div>
        <h2 class="text-center mb-4">เข้าสู่ระบบ ผู้ดูแลระบบ</h2>
        <p class="text-muted text-center">โปรดเข้าสู่ระบบด้วยบัญชีของคุณ</p>
        <?php if(isset($_SESSION['error'])) :?>
            <div class="alert alert-danger text-center">
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>
        <form action="login-register-db.php" method="post">
            <div class="mb-3">
                <input type="text" name="username" placeholder="ชื่อผู้ใช้" class="form-control" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" placeholder="รหัสผ่าน" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
            <div class="mt-3 text-center">
                <p>ยังไม่มีบัญชีผู้ใช้ <a href="#">ติดต่อผู้ดูแล</a></p>
            </div>
        </form>
    </div>    
    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>