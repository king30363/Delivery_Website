<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['owid'])) {
        header('location: login.php');
    }

    if (isset($_GET['logout'])) {
        session_destroy();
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
        <h2>การจัดการข้อมูลร้านอาหาร</h2>
        <?php 
            $restaurant = "SELECT * FROM `restaurant` WHERE `owner_id` = '$id'";
            $result = $conn->query($restaurant);
            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    $restaurant_id = $row['restaurant_id'];
                    $restaurant_name = $row['restaurant_name'];
                    $address_line1 = $row['address_line1'];
                    $type_id = $row['type_of_restaurant_id'];
                    $cover_image = $row['cover_image'];
                    $date = $row['date'];
                }
            }else {
                $restaurant_name = NULL;
            }
        ?>
        <?php if(isset($restaurant_name)) : ?>
            <?php $disabled = (isset($_GET['edit-restaurant'])) ? '' : 'disabled' ?>
            <form action="data.php" method="post" enctype="multipart/form-data" class="p-4 border rounded bg-light">
                <div class="mb-3">
                    <input type="hidden" name="id" value="<?= $restaurant_id ?>" <?= $disabled ?>>
                    <label for="name" class="form-label">ชื่อร้านอาหาร</label>
                    <input type="text" name="name" class="form-control" placeholder="ชื่อร้านอาหาร" value="<?= $restaurant_name ?>" <?= $disabled ?> required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">ที่อยู่</label>
                    <input type="text" name="address" class="form-control" placeholder="ที่อยู่" value="<?= $address_line1 ?>" <?= $disabled ?> required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">ประเภทอาหาร</label>
                    <select name="type" class="form-select" <?= $disabled ?> required>
                        <?php 
                            $type_restaurant = "SELECT * FROM `type restaurant`";
                            $type_restaurant_result = $conn->query($type_restaurant);
                            if($type_restaurant_result->num_rows > 0){
                                while($type = $type_restaurant_result->fetch_assoc()){
                                    $selected = ($type['type_of_restaurant_id'] == $type_id) ? 'selected' : '';
                                    echo "<option value='" . $type['type_of_restaurant_id'] . "' $selected>" . $type['name'] . "</option>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="date" class="form-label">ใช้งานเมื่อ</label>
                    <input type="text" name="date" class="form-control" value="<?= $date ?>" disabled>
                </div>
                <div class="mb-3">
                    <label for="image" class="form-label">รูปภาพประจำตัว</label>
                    <input type="file" name="cover_image" id="image" class="form-control" accept="image/png, image/jpg, image/jpeg" placeholder="เลือกรูปภาพ" <?= $disabled ?>>
                </div>
                <?php if(isset($_GET['edit-restaurant'])) :?>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <button type="submit" name="edit-restaurant" class="btn btn-primary w-100">บันทึกข้อมูล</button>
                        </div>
                        <div class="col-md-6">
                            <a href="restaurant.php" class="btn btn-danger w-100">ยกเลิก</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="d-grid">
                        <a href="restaurant.php?edit-restaurant=1" class="btn btn-primary">แก้ไขข้อมูล</a>
                    </div>
                <?php endif; ?>
            </form>
        <?php else :?>
            <div class="alert alert-danger text-center">
                <div>คุณยังไม่มีร้านอาหาร</div>
            </div>
            <?php if(isset($_SESSION['errorf'])) :?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['errorf']; ?>
                    <?php unset($_SESSION['errorf']); ?>
                </div>
            <?php endif; ?>
            <form action="data.php" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <label for="name" class="form-label">ชื่อร้านอาหาร</label>
                    <input type="text" name="name" class="form-control" placeholder="ชื่อร้านอาหาร" required>
                </div>
                <div class="mb-3">
                    <label for="address" class="form-label">ที่อยู่</label>
                    <input type="text" name="address" class="form-control" placeholder="ที่อยู่" required>
                </div>
                <div class="mb-3">
                    <label for="type" class="form-label">ประเภทร้านอาหาร</label>
                    <select name="type" class="form-select" required>
                        <option value="" disabled selected>เลือกประเภทร้านอาหาร</option>
                        <?php 
                            $type_restaurant = "SELECT * FROM `type restaurant`";
                            $type_restaurant_result = $conn->query($type_restaurant);
                            if($type_restaurant_result->num_rows > 0){
                                while($type = $type_restaurant_result->fetch_assoc()){
                                    echo " <option value='" . $type['type_of_restaurant_id'] . "'>" . $type['name'] . "</option>";
                                }
                            }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="cover_image" class="form-label">รูปภาพประจำร้าน</label>
                    <input type="file" name="cover_image" class="form-control" accept="image/*" placeholder="เลือกรูปภาพ">
                </div>
                <div class="d-grid">
                    <button type="submit" name="insert-restaurant" class="btn btn-primary">ยืนยัน</button>
                </div>
            </form>
        <?php endif ?>
        
        <?php if(isset($restaurant_name)) : ?>
            <hr id="insert-type" class="my-5">
            <?php if(isset($_SESSION['error-type'])) :?>
                <div class="alert alert-danger text-center">
                    <?= $_SESSION['error-type']; ?>
                    <?php unset($_SESSION['error-type']); ?>
                </div>
            <?php endif; ?>
            <?php if(isset($_SESSION['success-type'])) :?>
                <div class="alert alert-success text-center">
                    <?= $_SESSION['success-type']; ?>
                    <?php unset($_SESSION['success-type']); ?>
                </div>
            <?php endif; ?>
                <h2>เพิ่มประเภทอาหาร</h2>
            <form action="data.php" method="post" class="p-4 border rounded bg-light">
                <div class="mb-3">
                    <input type="hidden" name="id" value="<?= $restaurant_id ?>">
                    <label for="name" class="form-label">ชื่อประเภท</label>
                    <input type="text" name="name" class="form-control" placeholder="ชื่อประเภทอาหาร" required>
                </div>
                <div class="d-grid">
                    <button type="submit" name="insert-restaurant-type" class="btn btn-primary">เพิ่มประเภทอาหาร</button>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-bordered mt-4 ">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>ชื่อประเภทอาหาร</th>
                            <th>ลบ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                            $type_food = "SELECT * FROM `type of food` WHERE `restaurant_id` = $restaurant_id";
                            $type_food_result = $conn->query($type_food);
                            if($type_food_result->num_rows > 0){
                                $counter = 1;
                                while($food_type = $type_food_result->fetch_assoc()){
                                    $ftid = $food_type['food_type_id'];
                                    echo "<tr><td>" . $counter . "</td>";
                                    echo "<td>" . $food_type["name"] . "</td>";
                                    $num = $conn->query("SELECT * FROM `food` WHERE `food_type_id` = '$ftid'");
                                    $amount = ($num->num_rows > 0 ? 'btn-secondary' : 'btn-danger');
                                    echo "<td>
                                        <form action='data.php' method='post'>
                                            <input type='hidden' name='id' value='" . $ftid . "'>
                                            <input type='hidden' name='num' value='" . $num->num_rows . "'>
                                            <button name='delete-type-food' class='btn " . $amount . "'>ลบ</button>
                                        </form>
                                    </td></tr>";
    
                                    $counter++;
                                }
                            }
                        ?>
                    </tbody>
                </table>
            </div>

        <?php endif ?> 
    </div>
    <div class="mt-5"></div>
    <script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
