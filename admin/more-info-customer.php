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
                <h3>รายละเอียดลูกค้า</h3>
            </div>
            <?php

                $id = $_POST['customer_id'];

                $sql = "SELECT * FROM `customer` WHERE customer_id = '$id'";
                $result = $conn->query($sql);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $username = $row['username'];
                        $email = $row['email'];
                        $profile = $row['profile'];
                        $address = $row['address_line1'];
                        $date = $row['date'];
                    }
                }

            ?>
            <div class="card-body">
                <h4 class="card-title">ชื่อผู้ใช้: <?= $username ?></h4>
                <p class="card-text"><strong>อีเมล:</strong> <?= $email ?></p>
                <p class="card-text"><strong>ที่อยู่:</strong> <?= $address ?></p>
                <div class="card-text">
                    <strong>รูปโปรไฟล์:</strong>
                    <ul class="list-group">
                        <img src="../image/<?= $profile ?>" alt="Profile Picture" class="rounded-circle border border-secondary shadow-sm" width="200" height="200">
                    </ul>
                </div>
                <div class="card-text">
                    <strong>รีวิว:</strong>
                    <ul class="list-group">
                        <?php
                            $sql3 = "SELECT * FROM `reviews` WHERE `customer_id` = '$id'";
                            $result_reviews = $conn->query($sql3);
                            
                            if ($result_reviews->num_rows > 0) {
                                while ($row3 = $result_reviews->fetch_assoc()) {
                                    echo '<li class="list-group-item"> ' . $row3['reviews'] . ' </li>';
                                }
                            } else {
                                echo '<li class="list-group-item"> ยังไม่มีรีวิว </li>';
                            }                            
                        ?>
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
