<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['aid'])) {
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
        header('location: login.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
    <title>SRTC Food Delivery : Admin</title>
</head>
<body>
    <?php 
        $id = $_SESSION['aid'];
        $sql = "SELECT * FROM `admin` WHERE `admin_id` = '$id'";
        $result = $conn->query($sql);

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                $username = $row['username'];
                $phone = $row['phone'];
                $email = $row['email'];
            }
        }
    ?>
    <div class="d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg" style="max-width: 500px; width: 100%;">
            <div class="card-body p-4">
                <h2 class="card-title text-center mb-4">แก้ไขข้อมูลส่วนตัว</h2>
                <form action="data.php" method="POST">
                    <div class="mb-3">
                        <input type="hidden" name="admin_id" value="<?= $id ?>">
                        <label for="firstName" class="form-label">ชื่อผู้ใช้</label>
                        <input type="text" class="form-control" name="username" value="<?= $username ?>" placeholder="Username">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">อีเมล</label>
                        <input type="email" class="form-control" name="email" value="<?= $email ?>" placeholder="Email">
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">เบอร์โทร</label>
                        <input type="phone" class="form-control" name="phone" value="<?= $phone ?>" placeholder="Phone">
                    </div>
                    <button type="submit" name="edit-information" class="btn btn-primary w-100">บันทึกข้อมูลส่วนตัว</button>
                </form>
            </div>
        </div>
    </div>
<script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>