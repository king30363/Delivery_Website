<?php 

session_start();
include ('../system/server.php');

if (!isset($_SESSION['aid'])) {
    $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    header('location: login.php');
}

$id = $_SESSION['aid'];
$u = "SELECT * FROM `admin` WHERE `admin_id` = '$id'";
$ru = $conn->query($u);

if($ru->num_rows > 0){
    while($r = $ru->fetch_assoc()){
        $username = $r['username'];
        $email = $r['email'];
        $profile = $r['profile'];
    }
}

?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Admin</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body>
<?php include ('nav-bar.php') ?>
<div class="d-flex">
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h3>รายละเอียดผู้ส่งอาหาร</h3>
            </div>
            <?php

                $id = $_POST['rider_id'];

                $sql = "SELECT * FROM `rider` WHERE rider_id = '$id'";
                $result = $conn->query($sql);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $username = $row['username'];
                        $name = $row['name'];
                        $lastname = $row['lastname'];
                        $email = $row['email'];
                        $profile = $row['profile'];
                        $date = $row['date'];
                    }
                }

            ?>
            <div class="card-body">
                <h4 class="card-title">ชื่อผู้ใช้: <?= $username ?></h4>
                <p class="card-text"><strong>ชื่อ:</strong> <?= $name ?></p>
                <p class="card-text"><strong>นามสกุล:</strong> <?= $lastname ?></p>
                <p class="card-text"><strong>อีเมล:</strong> <?= $email ?></p>
                <div class="card-text">
                    <strong>รูปโปรไฟล์:</strong>
                    <ul class="list-group">
                        <img src="../image/<?= $profile ?>" alt="Profile Picture" class="rounded-circle border border-secondary shadow-sm" width="200" height="200">
                    </ul>
                </div>
            </div>
            <div class="card-footer text-center text-muted">
                เข้าใช้งานเมื่อวันที่: <?= $date ?>
            </div>
        </div>
    </div>
</div>

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
