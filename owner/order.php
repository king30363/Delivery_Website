<?php 

    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['owid'])) {
        header('location: login.php');
    }

    $id = $_SESSION['owid'];
    $u = "SELECT * FROM `owner` WHERE `owner_id` = '$id'";
    $ru = $conn->query($u);

    if($ru->num_rows > 0){
        while($r = $ru->fetch_assoc()){
            $username = $r['username'];
            $email = $r['email'];
            $date = $r['date'];
            $profile = $r['profile'];
        }
    }

    $restaurant = "SELECT * FROM `restaurant` WHERE `owner_id` = '$id'";
    $result_restaurant = $conn->query($restaurant);
    if($result_restaurant->num_rows > 0){
        while($row_restaurant = $result_restaurant->fetch_assoc()){
            $restaurant_id = $row_restaurant['restaurant_id'];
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
    <title>SRTC Food Delivery : Restaurant</title>
</head>
<body class="bg-warning bg-opacity-25" style="background-image: url('../image/bg-web-restaurant.png');">

    <!-- Navbar -->
    <?php include('nav-bar.php'); ?>

    <div class="container mt-5">
        <?php if(isset($_SESSION['error'])) :?>
            <div class="fw-bold alert-dismissible alert alert-danger text-center" role="alert">
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <h1 class="text-center mb-4">รายการคำสั่งซื้อ</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>หมายเลขคำสั่งซื้อ ID</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ชื่อร้านค้า</th>
                        <th>ชื่อผู้ส่งอาหาร</th>
                        <th>วันที่</th>
                        <th>สถานะ</th>
                        <th>ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM `order` WHERE `restaurant_id` = '$restaurant_id' AND `status` = 'WfRA'";
                        $result = $conn->query($sql);
                        if($result->num_rows > 0){
                            while($order = $result->fetch_assoc()){
                                $restaurant_id = $order['restaurant_id'];
                                $rider_id = $order['rider_id'];
                                $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                                while($restaurant = $result_restaurant->fetch_assoc()){
                                    $restaurant_name = $restaurant['restaurant_name'];
                                }
                                
                                $result_rider = $conn->query("SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'");
                                while($rider = $result_rider->fetch_assoc()){
                                    $rider_username = $rider['username'];
                                }
                                echo "
                                <tr>
                                    <td>" . $order['order_id'] . "</td>
                                    <td>" . $username . "</td>
                                    <td>" . $restaurant_name . "</td>
                                    <td>" . $rider_username . "</td>
                                    <td>" . $order['date'] . "</td>
                                    <td> <span class='badge bg-warning fs-6'>" . status($order['status']) . "</span> </td>
                                ";
                                
                                echo "
                                    <td>
                                        <a href='data.php?order_id=" . $order['order_id'] . "' class='btn btn-sm btn-success'>รับรายการ</a>
                                        <form action='data.php' method='post' class='d-inline-block'>
                                            <input type='hidden' name='order_id' value='" . $order['order_id'] . "'>
                                            <button type='submit' class='btn btn-sm btn-danger " . ($order['status'] == 'WfRA   ' ? 'disabled' : '') . "' name='cancel-order'>ปฏิเสธ</button>
                                        </form>
                                    </td>
                                </tr>
                                ";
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

        <hr class="mt-5">

        <h1 class="text-center mb-4">รายการคำสั่งซื้อที่กำลังเตรียม</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>หมายเลขคำสั่งซื้อ</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ชื่อร้านค้า</th>
                        <th>ชื่อผู้ส่งอาหาร</th>
                        <th>วันที่</th>
                        <th>สถานะ</th>
                        <th>ดำเนินการ</th>
                    </tr>
                </thead>
                <tbody>
                <?php 
                    $sql = "SELECT * FROM `order` WHERE `restaurant_id` = '$restaurant_id' AND `status` = 'WfCOK'";
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        while($order = $result->fetch_assoc()){
                            $restaurant_id = $order['restaurant_id'];
                            $rider_id = $order['rider_id'];
                            
                            $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                            while($restaurant = $result_restaurant->fetch_assoc()){
                                $restaurant_name = $restaurant['restaurant_name'];
                            }

                            $result_rider = $conn->query("SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'");
                            while($rider = $result_rider->fetch_assoc()){
                                $rider_username = $rider['username'];
                            }

                            echo "
                            <tr>
                                <td>" . $order['order_id'] . "</td>
                                <td>" . $username . "</td>
                                <td>" . $restaurant_name . "</td>
                                <td>" . $rider_username . "</td>
                                <td>" . $order['date'] . "</td>
                                <td> <span class='badge bg-warning fs-6'>" . status($order['status']) . "</span> </td>
                            ";
                            echo '
                                <td>
                                    <a href="data.php?order_id_cook=' . $order['order_id'] . '" class="btn btn-sm btn-success">อาหารเสร็จแล้ว</a>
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