<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    if (!isset($_GET['id'])) {
        header('location: index.php');
    }

    $_SESSION['restaurant_id'] = $_GET['id'];
    $restaurant_id = $_GET['id'];

    $id = $_SESSION['id'];
    $u = "SELECT * FROM `customer` WHERE `customer_id` = '$id'";
    $ru = $conn->query($u);

    if($ru->num_rows > 0){
        while($r = $ru->fetch_assoc()){
            $username = $r['username'];
            $email = $r['email'];
            $date = $r['date'];
            $profile = $r['profile'];
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
    <title>SRTC Food Delivery</title>
</head>
<style>
.header-image {
    background-repeat: no-repeat;
    background-size: cover;
    background-attachment: fixed;
}
</style>
<body class="bg-primary bg-opacity-25" style="background-image: url('../image/bg-web-customer.png');">
    <!-- Navbar -->
    <?php include('nav-bar.php'); ?>

    <?php
        $namer_sql = "SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'";
        $namer_result = $conn->query($namer_sql);
        if ($namer_result->num_rows > 0) {
            while ($namer_row = $namer_result->fetch_assoc()) {
                $restaurant_name = $namer_row['restaurant_name'];
            }
        }
    ?>
    <header class="bg-primary text-white text-center py-5 header-image" style="background-image: url('../image/header-restasdad.jpg');">
        <h1><?= $restaurant_name ?></h1>
        <p>ยินดีต้อนรับสู่ร้านของเรา!</p>
    </header>
    <div class="container mt-5">
        <form method="post" action="restaurant.php?id=<?= $restaurant_id; ?>" class="mb-4">
            <div class="row d-flex justify-content-center">
                <div class="col-md-4">
                    <select name="category" class="form-select" onchange="this.form.submit()">
                        <option value="">ทั้งหมด</option>
                        <?php
                        $cat_sql = "SELECT * FROM `type of food` WHERE `restaurant_id` = '$restaurant_id'";
                        $cat_result = $conn->query($cat_sql);
                        if ($cat_result->num_rows > 0) {
                            while ($cat_row = $cat_result->fetch_assoc()) {
                                $selected = (isset($_POST['category']) && $_POST['category'] == $cat_row['food_type_id']) ? 'selected' : '';
                                echo '<option value="' . $cat_row['food_type_id'] . '" ' . $selected . '>' . $cat_row['name'] . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>
            </div>
        </form>
        <hr class="my-5">
        <div class="row d-flex justify-content-center">

            <?php

            if(isset($_POST['category']) AND $_POST['category'] != ""){
                $keyword = $_POST['category'];
                $sql = "SELECT * FROM `food` WHERE `restaurant_id` = '$restaurant_id' AND food_type_id = '$keyword'";
            }else{
                $sql = "SELECT * FROM `food` WHERE `restaurant_id` = '$restaurant_id'";
            }

            $result = $conn->query($sql);

            if($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '
                    <div class="col-sm-6 col-md-3 mb-3">
                        <div class="card h-100 shadow-sm">
                            <img src="../image/' . $row['image'] . '" class="card-img-top object-fit-cover" style="height: 300px;">
                            <div class="card-body">
                                <h5 class="card-title text-center">' . $row['name_food'] . '</h5>
                                <p class="card-text text-center text-muted">' . number_format(($row['price'] - ($row['price'] * ($row['discount'] / 100)))) . ' บาท</p>
                                <p class="card-text text-center text-success">ลด ' . $row['discount'] . ' % </p>
                            </div>
                            <div class="card-footer text-center">
                                <a href="cart-add.php?id=' . $row['food_id'] . '" class="btn btn-primary btn-sm w-50">🛒ใส่ตระกร้า</a>
                            </div>
                        </div>
                    </div>
                    ';
                }
            }else{
                echo '<p class="text-center">ไม่พบผลลัพธ์ที่ตรงกับการค้นหา</p>';
            }
            ?>            
        </div>
    </div>  
    <div class="container mt-5">
        <h3 class="text-center mt-4">แสดงความคิดเห็น</h3>
        <form action="data.php" method="post" class="mb-4">
            <div class="mb-3">
                <textarea name="reviews" class="form-control" rows="4" placeholder="กรอกความคิดเห็นของคุณ..." required></textarea>
            </div>
            <input type="hidden" name="restaurant_id" value="<?= $restaurant_id; ?>">
            <input type="hidden" name="customer_id" value="<?= $id; ?>">
            <button type="submit" name="rev" class="btn btn-success w-100">ส่งความคิดเห็น</button>
        </form>
        <hr>
    </div>
    <div class="container mt-5">
        <h3 class="text-center">ความคิดเห็นทั้งหมด</h3>
        <div class="mt-4">
            <?php
            $sql = "SELECT * FROM `reviews` INNER JOIN `customer` ON `reviews`.`customer_id` = `customer`.`customer_id` WHERE `reviews`.`restaurant_id` = '$restaurant_id'";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '
                    <div class="mb-4 p-3 border rounded bg-light">
                        <p><strong>' . $row['username'] . ':</strong></p>
                        <p>' . $row['reviews'] . '</p>
                        <p class="text-muted text-end">' . $row['date_reviews'] . '</p>
                    </div>
                    ';
                }
                echo '
                    <div class="p-1"> </div>
                    ';
            } else {
                echo '<p class="text-center text-muted">ยังไม่มีความคิดเห็น</p>';
            }
            ?>
        </div>
    </div>

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>