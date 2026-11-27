<?php 

    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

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
        <?php if(isset($_SESSION['error'])) :?>
            <div class="fw-bold alert-dismissible alert alert-danger text-center" role="alert">
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <h1 class="text-center mb-4">รายการคำสั่งซื้อ</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover shadow-sm">
                <thead class="table-success">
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
                        $sql = "SELECT * FROM `order` WHERE `customer_id` = '$id' AND `status` != 'SUC' AND `status` != 'CC'";
                        $result = $conn->query($sql);
                        if($result->num_rows > 0){
                            while($order = $result->fetch_assoc()){
                                $restaurant_id = $order['restaurant_id'];
                                $rider_id = $order['rider_id'];

                                $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                                while($restaurant = $result_restaurant->fetch_assoc()){
                                    $restaurant_name = $restaurant['restaurant_name'];
                                }

                                $rider_username = 'NULL';
                                $result_rider = $conn->query("SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'");
                                while($rider = $result_rider->fetch_assoc()){
                                    $rider_username = ($rider['username'] ? $rider['username'] : 'NULL');
                                }

                                echo "
                                <tr>
                                    <td>" . $order['order_id'] . "</td>
                                    <td>" . $username . "</td>
                                    <td>" . $restaurant_name . "</td>
                                    <td>" . ($rider_username ? $rider_username : 'NULL') . "</td>
                                    <td>" . $order['date'] . "</td>
                                    <td> <span class='badge bg-warning fs-6'>" . status($order['status']) . "</span> </td>
                                    <td> 
                                        <form action='data.php' method='post'>
                                            <input type='hidden' name='order_id' value='" . $order['order_id'] . "'>
                                            <button type='submit' class='btn btn-sm btn-danger " . ($order['status'] != 'WfR' ? 'disabled' : '') . "' name='cancel-order'>ยกเลิก</button>
                                        </form>
                                    </td>
                                </tr>
                                ";
                            }
                        }else {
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
        <h1 class="text-center mb-4">รายการประวัติคำสั่งซื้อ</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover shadow-sm">
                <thead class="table-success">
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
                    $sql = "SELECT * FROM `order` WHERE `customer_id` = '$id' AND `status` = 'SUC' OR `status` = 'CC'";
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        while($order = $result->fetch_assoc()){
                            $restaurant_id = $order['restaurant_id'];
                            if(!empty($order['rider_id'])){
                                $rider_id = $order['rider_id'];
                            }

                            $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                            while($restaurant = $result_restaurant->fetch_assoc()){
                                $restaurant_name = $restaurant['restaurant_name'];
                            }

                            if(isset($rider_id)){
                                $result_rider = $conn->query("SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'");
                                while($rider = $result_rider->fetch_assoc()){
                                    $rider_username = $rider['username'];
                                }
                            }
                            if($order['status'] == 'SUC'){
                                $bg = 'bg-success';
                            }else{
                                $bg = 'bg-danger';
                                $stclass = 'disabled';
                            }
                            echo "
                            <tr>
                                <td>" . $order['order_id'] . "</td>
                                <td>" . $username . "</td>
                                <td>" . $restaurant_name . "</td>
                                <td>" . (isset($rider_username) ? $rider_username : 'NULL') . "</td>
                                <td>" . $order['date'] . "</td>
                                <td> <span class='badge " . $bg . " fs-6'>" . status($order['status']) . "</span> </td>
                            ";
                            echo '
                                <td>
                                    <a href="receipt.php?order_id=' . $order['order_id'] . '" class="btn btn-sm btn-primary ' . $stclass . '">🧾ใบเสร็จ</a>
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