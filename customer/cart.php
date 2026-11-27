<?php 

    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    if(!isset($_SESSION['restaurant_id'])){
        header('location: index.php');
        $_SESSION['error'] = "โปรดเลือกซื้อในร้านค้าก่อน!";
    }

    $restaurant_id = $_SESSION['restaurant_id'];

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

    <h2 class="text-center mt-5">รายการอาหาร</h2>
    <div class="container mt-5">
    <form action="data.php" method="post">
        <table class="table table-bordered border-info">
            <thead>
                <tr>
                    <th> รูป </th>
                    <th> ชื่อ </th>
                    <th> ราคา </th>
                    <th style='width: 10%;'> จำนวน </th>
                    <th> รวม </th>
                    <th style="width: 20%;"> ดำเนินการ </th>
                </tr>
            </thead>
            <tbody>
                <?php 
                    //food all
                    $productID = [];
                    foreach(($_SESSION['cart'] ?? []) as $cartID => $productQty){
                        array_push($productID, $cartID);
                    }
    
                    $grand_total = 0;
                    $ids = 0;
                    if(count($productID)){
                        $ids = implode(', ', $productID);
                    }
    
                    $sql = "SELECT * FROM `food` WHERE `food_id` IN ($ids)";
                    $result = $conn->query($sql);
                    if($result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            $food_id = $row['food_id'];
                            echo "
                            <tr>
                                <td style='width: 10%;'> <img style='object-fit: cover; width: 100px; height: 100px;' src='../image/" . $row['image'] . "' class='img-fluid justify-content-center align-items-center overflow-hidden'> </td>
                                <td> " . $row['name_food'] . " </td>
                                <td> " . number_format(($row['price'] - ($row['price'] * ($row['discount'] / 100)))) . " </td>
                                <td> <input type='number' name='product[" . $food_id . "][quantity]' value='" . $_SESSION['cart'][$food_id] . "' class='form-control' min='0'> </td>
                                <td> " . number_format(($row['price'] - ($row['price'] * ($row['discount'] / 100))) * $_SESSION['cart'][$food_id]) . " </td>
                                <td>
                                    <div class='d-flex flex-column gap-2'>
                                        <form action='data.php' method='post' class='d-grid'>
                                            <input type='hidden' name='id' value='" . $food_id . "'>
                                            <button type='submit' name='delete-cart' class='btn btn-danger'>ลบรายการ</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            ";
                            $grand_total += ($row['price'] - ($row['price'] * ($row['discount'] / 100))) * $_SESSION['cart'][$food_id];
                        }
                    }else{
                        echo "
                        <tr>
                            <td colspan='6'> ไม่มีรายการอาหาร </td>
                        </tr>
                        ";
                    }
                ?>
                <tr>
                    <th colspan="4">
                        รวมทั้งหมด
                    </th> 
                    <td colspan="1">
                        <input type="hidden" name="grand-total" value="<?= $grand_total ?>">
                        <?= $grand_total ? number_format($grand_total) : 'ไม่มีข้อมูล'; ?>
                    </td> 
                    <td colspan="1" class="text-end"> 
                        <button type="submit" name="update-cart" class="btn btn-md btn-success"> อัพเดต </button>
                        <button type="submit" name="check-out" class="btn btn-md btn-primary"> สั่งซื้อ </button>
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
    </div>
    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>