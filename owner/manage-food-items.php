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
            $name = $r['name'];
            $lastname = $r['lastname'];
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
    }else{
        $_SESSION['errorf'] = "คุณต้องมีร้านอาหารก่อน";
        header('location: restaurant.php');
    }
    
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Restaurant</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body class="bg-warning bg-opacity-25" style="background-image: url('../image/bg-web-restaurant.png');">

    <!-- Navbar -->
    <?php include('nav-bar.php'); ?>

    <!-- Container -->
    <div class="container mt-5">
        <?php if(!isset($_GET['food-id'])) : ?>
            <?php if(isset($_SESSION['error'])) :?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['error']; ?>
                    <?php unset($_SESSION['error']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['success'])) :?>
                <div class="alert alert-success text-center">
                    <?= $_SESSION['success']; ?>
                    <?php unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>
            <h2 class="text-center mb-4">เพิ่มการรายการอาหาร</h2>
            <form action="data.php" method="post" enctype="multipart/form-data" class="p-4 border rounded bg-light">
                <div class="mb-3">
                    <input type="hidden" name="id" value="<?= $restaurant_id ?>">
                    <label for="name" class="form-label">ชื่อเมนู</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="กรอกชื่อเมนู" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label">ราคา</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="กรอกราคา" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label for="discount" class="form-label">ส่วนลด (%)</label>
                        <input type="number" name="discount" id="discount" class="form-control" min="0" placeholder="กรอกส่วนลด (ถ้ามี)">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">ประเภทอาหาร</label>
                    <select name="type" class="form-select" required>
                        <option value="" disabled selected>เลือกประเภทอาหาร</option>
                        <?php 
                            $type_food = "SELECT * FROM `type of food` WHERE `restaurant_id` = '$restaurant_id'";
                            $type_food_result = $conn->query($type_food);
                            if($type_food_result->num_rows > 0){
                                while($food_type = $type_food_result->fetch_assoc()){
                                    echo "<option value='" . $food_type['food_type_id'] . "'>" . $food_type['name'] . "</option>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">รูปภาพเมนู</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/png, image/jpg, image/jpeg" placeholder="เลือกรูปภาพ">
                </div>
                <div class="d-grid">
                    <button type="submit" name="insert-menu" class="btn btn-primary">เพิ่มเมนู</button>
                </div>
            </form>
        <?php else : ?>
            <?php 
            
            $food_id_edit = $_GET['food-id'];
            $sql_edit = "SELECT * FROM food WHERE food_id = '$food_id_edit'";
            $result_edit = $conn->query($sql_edit);
            while($row_edit = $result_edit->fetch_assoc()){
                $name = $row_edit['name_food'];
                $price = $row_edit['price'];
                $discount = $row_edit['discount'];
                $type = $row_edit['food_type_id'];
            }
                
            ?>
            <h2 class="text-center mb-4">แก้ไขรายการอาหาร</h2>
            <form action="data.php" method="post" enctype="multipart/form-data" class="p-4 border rounded bg-light">
                <div class="mb-3">
                    <input type="hidden" name="id" value="<?= $food_id_edit ?>">
                    <label for="name" class="form-label">ชื่อเมนู</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="กรอกชื่อเมนู" value="<?= $name ?>" required>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="price" class="form-label">ราคา</label>
                        <input type="number" name="price" id="price" class="form-control" placeholder="กรอกราคา" value="<?= $price ?>" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label for="discount" class="form-label">ส่วนลด (%)</label>
                        <input type="number" name="discount" id="discount" class="form-control" value="<?= $discount ?>" min="0" placeholder="กรอกส่วนลด (ถ้ามี)">
                    </div>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">ประเภทอาหาร</label>
                    <select name="type" class="form-select" required>
                        <option value="" disabled selected>เลือกประเภทอาหาร</option>
                        <?php 
                            $type_food = "SELECT * FROM `type of food` WHERE `restaurant_id` = '$restaurant_id'";
                            $type_food_result = $conn->query($type_food);
                            if($type_food_result->num_rows > 0){
                                while($food_type = $type_food_result->fetch_assoc()){
                                    $selected = ($food_type['food_type_id'] == $type) ? 'selected' : '';
                                    echo "<option value='" . $food_type['food_type_id'] . "' $selected>" . $food_type['name'] . "</option>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">รูปภาพเมนู</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/png, image/jpg, image/jpeg" placeholder="เลือกรูปภาพ">
                </div>
                <div class="row mb-3">
                    <div class="col-6 d-grid">
                        <button type="submit" name="edit-menu" class="btn btn-primary">บันทึกข้อมูล</button>
                    </div>
                    <div class="col-6 d-grid">
                        <a role='button' href='manage-food-items.php' class='btn btn-danger d-grid'>ยกเลิก</a>
                    </div>
                </div>
            </form>
        <?php endif; ?>
        
        <h2 class="text-center mt-5">รายการอาหาร</h2>
        <div class="table-responsive">
            <table class="table table-bordered mt-4">
                <thead>
                    <tr>
                        <th> รูปภาพเมนู </th>
                        <th> ชื่อเมนู </th>
                        <th> ราคา </th>
                        <th> ส่วนลด </th>
                        <th> ประเภทอาหาร </th>
                        <th> ดำเนินการ </th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                        //food all
                        $sql = "SELECT * FROM `food` WHERE `restaurant_id` = '$restaurant_id'";
                        $result = $conn->query($sql);
                        if($result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                                $food_id = $row['food_id'];
                                $food_type_id = $row['food_type_id'];
                                $resulttype = $conn->query("SELECT * FROM `type of food` WHERE `food_type_id` = '$food_type_id'");
                                if($resulttype->num_rows > 0){
                                    while($row1 = $resulttype->fetch_assoc()){
                                        $type_name = $row1['name'];
                                    }
                                }
                                echo "
                                <tr>
                                    <td style='width: 10%;'> <img style='object-fit: cover; width: 100px; height: 100px;' src='../image/" . $row['image'] . "' class='img-fluid justify-content-center align-items-center overflow-hidden'> </td>
                                    <td> " . $row['name_food'] . " </td>
                                    <td> " . number_format($row['price']) . " </td>
                                    <td> " . $row['discount'] . " </td>
                                    <td> " . $type_name . " </td>
                                    <td>
                                        <div class='d-flex flex-column gap-2'>
                                            <form action='data.php' method='post' class='d-grid' onsubmit='return confirm(\"คุณแน่ใจว่าจะลบข้อมูลนี้?\")'>
                                                <input type='hidden' name='id' value='" . $food_id . "'>
                                                <button type='submit' name='delete-menu' class='btn btn-danger'>ลบรายการ</button>
                                            </form>
                                            <a role='button' href='manage-food-items.php?food-id=" . $food_id . "' class='btn btn-primary d-grid'>แก้ไขรายการ</a>
                                        </div>
                                    </td>
                                </tr>
                                ";
                            }
                        }else{
                            echo "
                            <tr>
                                <td colspan='6'> ไม่มีรายการอาหาร </td>
                            </tr>
                            ";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
