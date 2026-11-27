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
<div class="d-flex">
    <?php include ('nav-bar.php') ?>
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-dark text-white text-center">
                <h3>รายละเอียดร้านอาหาร</h3>
            </div>
            <?php

                $id = $_POST['restaurant_id'];

                $sql = "SELECT * FROM `restaurant` WHERE restaurant_id = '$id'";
                $result = $conn->query($sql);

                if($result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        $name = $row['restaurant_name'];
                        $address = $row['address_line1'];
                        $date = $row['date'];

                        $restaurant_type = $row['type_of_restaurant_id'];
                        $sql1 = "SELECT * FROM `type restaurant` WHERE `type_of_restaurant_id` = '$restaurant_type'";
                        $result1 = $conn->query($sql1);
                        if ($result1->num_rows > 0) {
                            while ($row1 = $result1->fetch_assoc()) {
                                $type_name = $row1['name'];
                            }
                        }
                        
                        $owner_id = $row['owner_id'];
                        $sql2 = "SELECT * FROM `owner` WHERE `owner_id` = '$owner_id'";
                        $result2 = $conn->query($sql2);
                        if ($result2->num_rows > 0) {
                            while ($row2 = $result2->fetch_assoc()) {
                                $owner_name = $row2['name'] . " " . $row2['lastname'];
                            }
                        }
                    }
                }

            ?>
            <div class="card-body">
                <h4 class="card-title">ชื่อร้าน: <?= $name ?></h4>
                <p class="card-text"><strong>ชื่อเจ้าของร้าน:</strong> <?= $owner_name ?></p>
                <p class="card-text"><strong>ที่อยู่:</strong> <?= $address ?></p>
                <p class="card-text"><strong>ประเภทอาหาร:</strong> <?= $type_name ?></p>
                <div class="card-text">
                    <strong>รีวิว:</strong>
                    <ul class="list-group">
                        <?php
                            $sql3 = "SELECT * FROM `reviews` WHERE `restaurant_id` = '$id'";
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
                เปิดร้านเมื่อวันที่: <?= $date ?>
            </div>
        </div>
    </div>
</div>

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
