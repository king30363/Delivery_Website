<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['aid'])) {
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
        header('location: login.php');
    }

    $id = $_SESSION['aid'];
    $u = "SELECT * FROM `admin` WHERE `admin_id` = '$id'";
    $ru = $conn->query($u);

    if($ru->num_rows > 0){
        while($r = $ru->fetch_assoc()){
            $username = $r['username'];
            $email = $r['email'];
            $profile = $r['profile'];
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SRTC Food Delivery : Admin</title>
    <link href="../system/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="../system/custom-style.css" rel="stylesheet">
</head>
<body class="bg-warning bg-opacity-25" style="background-image: url('../image/bg-web-restaurant.png');">

<?php include ('nav-bar.php') ?>

<!-- Sidebar -->
<div class="d-flex">

    <!-- Main Content -->
    <div class="p-4" style="flex-grow: 1;">
        <?php if(isset($_SESSION['success'])) :?>
            <div class="alert alert-success text-center">
                <?= $_SESSION['success']; ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <h2 class="text-center text-dark mb-4">ร้านอาหาร</h2>
        
        <!-- Table -->
        <div class="card shadow">
            <div class="card-header">
                รายละเอียดเกี่ยวกับเจ้าของร้านอาหาร
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>ชื่อร้านอาหาร</th>
                            <th>เจ้าของร้าน</th>
                            <th>วันที่</th>
                            <th>ดำเนินการ</th>
                            <th>ดูเพิ่มเติม</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                        $sql = "SELECT `owner`.*, `owner`.`status` AS `o_status`, `owner`.`owner_id` AS `owner_id`, `restaurant`.`restaurant_name` AS `restaurant_name`, `restaurant`.`restaurant_id` AS `restaurant_id` FROM `owner` LEFT JOIN `restaurant` ON `owner`.`owner_id` = `restaurant`.`owner_id`";
                        $result = $conn->query($sql);

                        if($result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                                echo "
                                    <tr>
                                        <td>" . $row['owner_id'] . "</td>
                                        <td>" . ($row['restaurant_name'] ? $row['restaurant_name'] : '<div class="text-danger">ผู้ใช้ยังไม่สร้างร้านอาหาร</div>') . "</td>
                                        <td>" . $row['name'] . " " . $row['lastname'] . "</td>
                                        <td>" . $row['date'] . "</td>
                                ";

                                echo "
                                    <td>
                                        <form action='data.php' method='POST' class='align-items-center d-flex'>
                                            <select class='form-select w-50' name='status'>
                                                <option value='verification' " . ($row['o_status'] == 'verification' ? 'selected' : '') . ">รอยืนยัน</option>
                                                <option value='confirmed' " . ($row['o_status'] == 'confirmed' ? 'selected' : '') . ">ยืนยันแล้ว</option>
                                                <option value='cancel' " . ($row['o_status'] == 'cancel' ? 'selected' : '') . ">ยกเลิก</option>
                                            </select>
                                            <input type='hidden' name='owner_id' value='" . $row['owner_id'] . "'>
                                            <button type='submit' name='update-restaurant' class='btn btn-primary btn-sm ms-2 btn-no-wrap'>อัพเดต</button>
                                        </form>
                                    </td>
                                ";
                                
                                echo "
                                        <td> 
                                            <form action='more-info-restaurant.php' method='POST' class='align-items-center d-flex'> 
                                                <input type='hidden' name='restaurant_id' value='" . $row['restaurant_id'] . "'>
                                                <button type='submit' name='more-info' class='btn btn-primary btn-sm ms-2' " . ($row['restaurant_name'] ? $row['restaurant_name'] : 'disabled') . ">ดูเพิ่มเติม</button>
                                            </form>
                                        </td>
                                    </tr>
                                ";
                            }
                        }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="../system/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
