<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    if (isset($_GET['logout'])) {
        session_destroy();
        header('location: login.php');
    }
    if(isset($_SESSION['cart'])){  
        unset($_SESSION['cart']); 
        $error_cart = "การสั่งซื้อถูกยกเลิก";
    }

    unset($_SESSION['restaurant_id']);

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
<body class="bg-primary bg-opacity-25" style="background-image: url('../image/bg-web-customer.png');">
    <!-- Navbar -->
    <?php include('nav-bar.php'); ?>

    <div class="container mt-5">
        <?php if(isset($error_cart)) :?>
            <div class="fw-bold alert-dismissible alert alert-danger text-center" role="alert">
                <?= $error_cart; ?>
                <?php unset($error_cart); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])) :?>
            <div class="fw-bold alert-dismissible alert alert-danger text-center" role="alert">
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <h1 class="text-center mb-4">รายการร้านอาหาร</h1>
        <form method="GET" class="mb-4 text-center">
            <input type="text" name="search" class="form-control d-inline-block w-50" placeholder="ค้นหาร้านอาหาร...">
            <button type="submit" class="btn btn-primary">ค้นหา🔍</button>
        </form>
        
        <hr class="my-5">
        <div class="row d-flex justify-content-center">

            <?php
            if(isset($_GET['search'])){
                $keyword = $_GET['search'];
                $sql = "SELECT * FROM `restaurant` r JOIN `owner` o ON r.owner_id = o.owner_id WHERE o.status = 'confirmed' AND restaurant_name LIKE '%$keyword%'";
            }else{
                $sql = "SELECT * FROM `restaurant` r JOIN `owner` o ON r.owner_id = o.owner_id WHERE o.status = 'confirmed'";
            }
            $result = $conn->query($sql);

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo '
                    <div class="col-12 col-sm-6 col-md-4 col-lg-3 mb-3">
                        <div class="card h-100">
                            <img src="../image/' . $row['cover_image'] . '" class="card-img-top object-fit-cover" style="height: 300px;">
                            <div class="card-body">
                                <h5 class="card-title">' . $row['restaurant_name'] . '</h5>
                                <p class="card-text">' . $row['address_line1'] . '</p>
                            </div>
                            <div class="card-footer text-center">
                                <a href="restaurant.php?id=' . $row['restaurant_id'] . '" class="btn btn-primary btn-sm w-50">🛒สั่งซื้อ</a>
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

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>