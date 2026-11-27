<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['owid'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    if (isset($_GET['logout'])) {
        session_destroy();
        header('location: login.php');
    }

    $id = $_SESSION['owid'];
    $u = "SELECT * FROM `owner` WHERE `owner_id` = '$id'";
    $ru = $conn->query($u);

    if($ru->num_rows > 0){
        while($r = $ru->fetch_assoc()){
            $username = $r['username'];
            $name = $r['name'];
            $lastname = $r['lastname'];
            $email = $r['email'];
            $date = $r['date'];
            $profile = $r['profile'];
        }
    }   
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Restaurant</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body class="bg-warning bg-opacity-25" style="background-image: url('../image/bg-web-restaurant.png');">

    <!-- Navbar -->
    <?php include('nav-bar.php'); ?>

    <!-- Container -->
    <div class="container mt-5">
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
        <?php if(!empty($_SESSION['errors'])) : ?>
            <div class="alert alert-danger text-center" style="padding: 10px; margin: 0 auto;">
                <?php foreach($_SESSION['errors'] as $error): ?>
                    <p><?php echo $error; ?></p>
                <?php endforeach; ?>
                <?php unset($_SESSION['errors']); ?>
            </div>
        <?php endif; ?>
        <h2>การจัดการข้อมูลส่วนตัวเจ้าของร้านอาหาร</h2>
        <?php $disabled = (isset($_GET['edit-information'])) ? '' : 'disabled' ?>
        <form action="data.php" method="post" enctype="multipart/form-data" class="p-4 border rounded bg-light" onsubmit='return confirm("อัพเดตข้อมูลส่วนตัว")'>
            <div class="mb-3">
                <input type="hidden" name="id" value="<?= $id ?>">
                <label for="username" class="form-label">ชื่อผู้ใช้</label>
                <input type="text" name="username" class="form-control" placeholder="ชื่อผู้ใช้" value="<?= $username ?>" <?= $disabled ?> required>
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">ชื่อ</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="ชื่อ" value="<?= $name ?>" <?= $disabled ?> required>
                </div>
                <div class="col-md-6">
                    <label for="lastname" class="form-label">นามสกุล</label>
                    <input type="text" name="lastname" class="form-control" placeholder="นามสกุล" value="<?= $lastname ?>" <?= $disabled ?> required>
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">อีเมล</label>
                <input type="email" name="email" class="form-control" placeholder="อีเมล" value="<?= $email ?>" <?= $disabled ?> required>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">ใช้งานเมื่อ</label>
                <input type="text" name="date" class="form-control" value="<?= $date ?>" disabled>
            </div>
            <div class="mb-3">
                <label for="image" class="form-label">รูปภาพประจำตัว</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/png, image/jpg, image/jpeg" <?= (isset($_GET['edit-information'])) ? '' : 'disabled' ?>>
            </div>
            <?php if(isset($_GET['edit-information'])) :?>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button type="submit" name="edit-information" class="btn btn-primary w-100">บันทึกข้อมูล</button>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php" class="btn btn-danger w-100">ยกเลิก</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-grid">
                    <a href="index.php?edit-information=1" class="btn btn-primary">แก้ไขข้อมูล</a>
                </div>
            <?php endif; ?>
        </form>
        <hr class="my-5">
        <?php $p_disabled = (isset($_GET['change-password'])) ? '' : 'disabled' ?>
        <h2 id="pwd">เปลี่ยนรหัสผ่าน</h2>
        <form action="data.php" method="post" class="p-4 border rounded bg-light" onsubmit='return confirm("ยืนยันการเปลี่ยนรหัสผ่าน?")'>
            <div class="row mb-3">
                <div class="col-md-4">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <label for="password" class="form-label">รหัสผ่าน</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="รหัสผ่าน" <?= $p_disabled ?> required>
                </div>
                <div class="col-md-4">
                    <label for="new-password" class="form-label">รหัสผ่านใหม่</label>
                    <input type="password" name="new-password" class="form-control" placeholder="รหัสผ่านใหม่" <?= $p_disabled ?> required>
                </div>
                <div class="col-md-4">
                    <label for="confirm-password" class="form-label">ยืนยันรหัสผ่าน</label>
                    <input type="password" name="confirm-password" class="form-control" placeholder="ยืนยันรหัสผ่าน" <?= $p_disabled ?> required>
                </div>    
            </div>
            <?php if(isset($_GET['change-password'])) :?>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <button type="submit" name="change-password" class="btn btn-primary w-100">บันทึกข้อมูล</button>
                    </div>
                    <div class="col-md-6">
                        <a href="index.php" class="btn btn-danger w-100">ยกเลิก</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="d-grid">
                    <a href="index.php?change-password=1#pwd" class="btn btn-primary">เปลี่ยนรหัสผ่าน</a>
                </div>
            <?php endif; ?>
        </form>
    </div>
    <div class="mt-5"></div>
    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
