<?php 

    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    $order_id = $_GET['order_id'];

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
    <?php 
    
    $sql = "SELECT * FROM `order` WHERE `order_id` = '$order_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $order_id = $row['order_id'];
            $restaurant_id = $row['restaurant_id'];
            $customer_id = $row['customer_id'];
            $rider_id = $row['rider_id'];
            $date = $row['date'];
            $total = $row['total'];
        }
    }
    
    ?>

    <div class="container my-5">
        <!-- Header -->
        <div class="text-center mb-4">
            <h1 class="display-5">ใบเสร็จ สั่งซื้อ</h1>
            <p class="lead">ขอบคุณสำหรับการใช้บริการ!</p>
        </div>

        <!-- Order Details -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">คำสั่งซื้อเลขที่ #<?= $order_id ?></h5>
                <p class="card-text">วันที่: <strong> <?= $date ?> </strong></p>
                <hr>

                <!-- Table for order items -->
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">รายการ</th>
                            <th scope="col">จำนวน</th>
                            <th scope="col">ราคา</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $sql_item = "SELECT * FROM `order_item` WHERE `order_id` = '$order_id'";
                            $result_item = $conn->query($sql_item);
                            if($result_item->num_rows > 0){
                                while($items = $result_item->fetch_assoc()){
                                    $food_id = $items['food_id'];
                                    $quantity = $items['quantity'];
                                    $price = $items['price'];

                                    $sql_food = "SELECT * FROM `food` WHERE `food_id` = '$food_id'";    
                                    $result_food = $conn->query($sql_food);
                                    if($result_food->num_rows > 0){
                                        while($food = $result_food->fetch_assoc()){
                                            $food_name = $food['name_food'];
                                        }
                                    }

                                    echo '
                                    <tr>
                                        <td>' . $food_name . '</td>
                                        <td>' . $quantity . '</td>
                                        <td>' . number_format($price) . ' .-</td>
                                    </tr>
                                    ';
                                }
                            }else {
                                echo '
                                    <tr>
                                        <td colspan="3"> ไม่มีรายการ คำสั่งซื้อไม่ถูกต้อง </td>
                                    </tr>
                                    ';
                            }
                        ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2" class="text-end">Total</th>
                            <th><?= number_format($total) ?> .-</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Delivery Information -->
        <?php 
            $sql = "SELECT * FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $restaurant_name = $row['restaurant_name'];
                }
            }
            $sql = "SELECT * FROM `customer` WHERE `customer_id` = '$customer_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $customer_username = $row['username'];
                    $address = $row['address_line1'];
                }
            }
            $sql = "SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'";
            $result = $conn->query($sql);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $rider_username = $row['username'];
                    $rider_name = $row['name'];
                    $rider_lastname = $row['lastname'];
                }
            }
        ?>
        <div class="card shadow-sm my-4">
            <div class="card-body">
                <h5 class="card-title">รายละเอียดการจัดส่ง</h5>
                <p><strong>ชื่อร้านค้า:</strong> <?= $restaurant_name ?> </p>
                <p><strong>ผู้รับสินค้า:</strong> <?= $customer_username ?> </p>
                <p><strong>ที่อยู่จัดส่ง:</strong> <?= $address ?> </p>
                <p><strong>ผู้จัดส่ง:</strong> <?= $rider_username . " : " . $rider_name . " " . $rider_lastname ?> </p>
            </div>
        </div>

        <!-- Footer with buttons -->
        <div class="text-center">
            <button class="none-print btn btn-primary print-btn" onclick="window.print()">พิมพ์ใบเสร็จ</button>
            <a href="order.php" class="none-print btn print-btn btn-secondary">กลับสู่ประวัติคำสั่งซื้อ</a>
        </div>
    </div>

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>