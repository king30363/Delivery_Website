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
        <h1 class="text-center mb-4">รายการคำสั่งซื้อที่กำลังส่ง</h1>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>หมายเลขคำสั่งซื้อ</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ชื่อร้านค้า</th>
                        <th>ชื่อผู้ส่งอาหาร</th>
                        <th>วันที่</th>
                        <th>ราคารวม</th>
                        <th>สถานะ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM `order` WHERE `restaurant_id` = '$restaurant_id' AND `status` = 'GING'";
                        $result = $conn->query($sql);
                        if($result->num_rows > 0){
                            while($order = $result->fetch_assoc()){
                                $restaurant_id = $order['restaurant_id'];
                                $rider_id = $order['rider_id'];
                                $customer_id = $order['customer_id'];
                                
                                $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                                while($restaurant = $result_restaurant->fetch_assoc()){
                                    $restaurant_name = $restaurant['restaurant_name'];
                                }
                                
                                $result_rider = $conn->query("SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'");
                                while($rider = $result_rider->fetch_assoc()){
                                    $rider_username = $rider['username'];
                                }

                                $result_customer = $conn->query("SELECT * FROM `customer` WHERE `customer_id` = '$customer_id'");
                                while($customer = $result_customer->fetch_assoc()){
                                    $customer_username = $customer['username'];
                                }
                                echo "
                                <tr>
                                    <td>" . $order['order_id'] . "</td>
                                    <td>" . $customer_username . "</td>
                                    <td>" . $restaurant_name . "</td>
                                    <td>" . $rider_username . "</td>
                                    <td>" . $order['date'] . "</td>
                                    <td>" . $order['total'] . "</td>
                                    <td> <span class='badge bg-warning fs-6'>" . status($order['status']) . "</span> </td>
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

        <h1 class="text-center mb-4">ประวัติรายการคำสั่งซื้อ</h1>

        <form action="order-history.php" method="post" class="mb-4 text-center d-flex align-items-center justify-content-center gap-2">
            <label for="start_datetime" class="me-2">ตั้งแต่: </label>
            <input type="datetime-local" id="start_datetime" name="start_datetime" class="form-control me-2" value="<?= isset($_POST['start_datetime']) ? $_POST['start_datetime'] : ''; ?>">

            <label for="end_datetime" class="me-2">ถึง: </label>
            <input type="datetime-local" id="end_datetime" name="end_datetime" class="form-control me-2" value="<?= isset($_POST['end_datetime']) ? $_POST['end_datetime'] : ''; ?>">

            <button type="submit" class="btn btn-primary">ยืนยัน</button>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-primary">
                    <tr>
                        <th>หมายเลขคำสั่งซื้อ</th>
                        <th>ชื่อลูกค้า</th>
                        <th>ชื่อร้านค้า</th>
                        <th>ชื่อผู้ส่งอาหาร</th>
                        <th>วันที่</th>
                        <th>ราคารวม</th>
                        <th>สถานะ</th>
                        <th>ดูรายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                <?php 

                    if(!empty($_POST['start_datetime']) && !empty($_POST['end_datetime']) ){
                        $start = str_replace('T', ' ', $_POST['start_datetime']);
                        $end = str_replace('T', ' ', $_POST['end_datetime']);
                        $sql = "SELECT * FROM `order` WHERE `restaurant_id` = '$restaurant_id' AND `status` = 'SUC' AND `date` BETWEEN '{$start}' AND '{$end}'";
                    }else{
                        $sql = "SELECT * FROM `order` WHERE `restaurant_id` = '$restaurant_id' AND (`status` = 'SUC' OR `status` = 'CC')";
                    }
                    
                    $grantotal = 0;
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        while($order = $result->fetch_assoc()){
                            $restaurant_id = $order['restaurant_id'];
                            $rider_id = $order['rider_id'];
                            $customer_id = $order['customer_id'];
                            $grantotal += $order['total'];
                            
                            $result_restaurant = $conn->query("SELECT `restaurant_name` FROM `restaurant` WHERE `restaurant_id` = '$restaurant_id'");
                            while($restaurant = $result_restaurant->fetch_assoc()){
                                $restaurant_name = $restaurant['restaurant_name'];
                            }

                            $result_rider = $conn->query("SELECT * FROM `rider` WHERE `rider_id` = '$rider_id'");
                            while($rider = $result_rider->fetch_assoc()){
                                $rider_username = $rider['username'];
                            }

                            $result_customer = $conn->query("SELECT * FROM `customer` WHERE `customer_id` = '$customer_id'");
                            while($customer = $result_customer->fetch_assoc()){
                                $customer_username = $customer['username'];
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
                                <td>" . $customer_username . "</td>
                                <td>" . $restaurant_name . "</td>
                                <td>" . $rider_username . "</td>
                                <td>" . $order['date'] . "</td>
                                <td>" . number_format($order['total']) . "</td>
                                <td> <span class='badge " . $bg . " fs-6'>" . status($order['status']) . "</span> </td>
                            ";

                            echo '
                                <td>
                                    <a href="receipt.php?order_id=' . $order['order_id'] . '" class="btn ' . $stclass . ' btn-sm btn-primary">ใบเสร็จ</a>
                                </td>
                            </tr>
                            ';
                        }

                    }else{
                        echo '
                        <tr>
                            <td colspan="8"> 
                                ไม่มีรายการ
                            </td>
                        </tr>
                        ';
                    }

                ?>
                </tbody>
                <tfoot>
                    <tr> 
                        <td colspan="4"> ทั้งหมด <?= number_format($result->num_rows) ?> รายการ </td>
                        <td colspan="4"> รายได้ทั้งหมด <?= number_format($grantotal) ?>.- THB </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>