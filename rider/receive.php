<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['rid'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    $id = $_SESSION['rid'];
    $u = "SELECT * FROM `rider` WHERE `rider_id` = '$id'";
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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
    <title>SRTC Food Delivery : Rider</title>
</head>
<body class="bg-success bg-opacity-25" style="background-image: url('../image/bg-web-rider.png');">
    <!-- Navbar -->
    <?php include('nav-bar.php'); ?>

    <div class="container mt-5">
        <h1 class="text-center mb-4">รอร้านรับรายการ</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>หมายเลขคำสั่งซื้อ</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ที่อยู่</th>
                        <th>ชื่อร้านอาหาร</th>
                        <th>วันที่</th>
                        <th>สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM `order` WHERE `rider_id` = '$id' AND `status` = 'WfRA' OR `status` = 'WfCOK'";
                        $result = $conn->query($sql);
                        if($result->num_rows > 0){
                            while($order = $result->fetch_assoc()){
                                $restaurant_id = $order['restaurant_id'];
                                $customer_id = $order['customer_id'];

                                $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                                while($restaurant = $result_restaurant->fetch_assoc()){
                                    $restaurant_name = $restaurant['restaurant_name'];
                                }

                                $result_customer = $conn->query("SELECT * FROM `customer` WHERE `customer_id` = '$customer_id'");
                                while($customer = $result_customer->fetch_assoc()){
                                    $customer_username = $customer['username'];
                                    $address = $customer['address_line1'];
                                }

                                echo "
                                <tr>
                                    <td>" . $order['order_id'] . "</td>
                                    <td>" . $customer_username . "</td>
                                    <td>" . $address . "</td>
                                    <td>" . $restaurant_name . "</td>
                                    <td>" . $order['date'] . "</td>
                                    <td> <span class='badge bg-warning fs-6'>" . status($order['status']) . "</span> </td>
                                ";
                            }
                        }else{
                            echo '
                            <tr>
                                <td colspan="6"> 
                                    ไม่มีรายการ
                                </td>
                            </tr>
                            ';
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <hr class="mt-5">

        <h1 class="text-center mb-4">รายการที่ต้องไปส่ง</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>หมายเลขคำสั่งซื้อ</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ที่อยู่</th>
                        <th>ชื่อร้านอาหาร</th>
                        <th>วันที่</th>
                        <th>สถานะ</th>
                        <th>ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $sql = "SELECT * FROM `order` WHERE `rider_id` = '$id' AND `status` = 'GING'";
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        while($order = $result->fetch_assoc()){
                            $restaurant_id = $order['restaurant_id'];
                            $customer_id = $order['customer_id'];

                            $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                            while($restaurant = $result_restaurant->fetch_assoc()){
                                $restaurant_name = $restaurant['restaurant_name'];
                            }

                            $result_customer = $conn->query("SELECT * FROM `customer` WHERE `customer_id` = '$customer_id'");
                            while($customer = $result_customer->fetch_assoc()){
                                $customer_username = $customer['username'];
                                $address = $customer['address_line1'];
                            }

                            echo "
                            <tr>
                                <td>" . $order['order_id'] . "</td>
                                <td>" . $customer_username . "</td>
                                <td>" . $address . "</td>
                                <td>" . $restaurant_name . "</td>
                                <td>" . $order['date'] . "</td>
                                <td> <span class='badge bg-success fs-6'>" . status($order['status']) . "</span> </td>
                            ";
                            echo '
                                <td>
                                    <a href="data.php?order_id_suc=' . $order['order_id'] . '" class="btn btn-sm btn-success">Success</a>
                                </td>
                            </tr>
                            ';
                        }
                    }else{
                        echo '
                        <tr>
                            <td colspan="7"> 
                                ไม่มีรายการ
                            </td>
                        </tr>
                        ';
                    }
                ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>