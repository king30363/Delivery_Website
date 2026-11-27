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
<body class="bg-info bg-opacity-25">

<?php include ('nav-bar.php') ?>

<!-- Sidebar -->
<div class="d-flex">
    <!-- Main Content -->
    <div class="p-4" style="flex-grow: 1;">
        <?php if(isset($_SESSION['errors'])) :?>
            <div class="alert alert-danger text-center">
                <?= $_SESSION['errors']; ?>
                <?php unset($_SESSION['errors']); ?>
            </div>
        <?php endif; ?>
        <?php if(isset($_SESSION['success'])) :?>
            <div class="alert alert-success text-center">
                <?= $_SESSION['success']; ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>
        <h2 class="text-center text-dark mb-4">ประเภทร้านอาหาร</h2>
        <form action="data.php" method="post" class="p-4 border rounded bg-light">
            <div class="mb-3">
                <label for="name" class="form-label">ชื่อประเภทร้านอาหาร</label>
                <input type="text" name="name" class="form-control" placeholder="ชื่อประเภทร้านอาหาร" required>
            </div>
            <div class="d-grid">
                <button type="submit" name="insert-restaurant-type" class="btn btn-primary">เพิ่มประเภทร้านอาหาร</button>
            </div>
        </form>
        <!-- Table -->
        <div class="card mt-5 shadow">
            <div class="card-header">
                รายละเอียดเกี่ยวกับประเภทร้านอาหาร
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead class="table-info">
                        <tr>
                            <th>#</th>
                            <th>ชื่อ</th>
                            <th>จำนวนร้านที่ใช้งาน</th>
                            <th>ดำเนินการ</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                        $sql = "SELECT * FROM `type restaurant`";
                        $result = $conn->query($sql);

                        if($result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                                $rtid = $row['type_of_restaurant_id'];
                                $num = $conn->query("SELECT * FROM `restaurant` WHERE `type_of_restaurant_id` = '$rtid'");
                                echo "
                                    <tr>
                                        <td>" . $rtid . "</td>
                                        <td>" . $row['name'] . "</td>
                                        <td>" . $num->num_rows . "</td>
                                ";
                                $amount = ($num->num_rows > 0 ? 'btn-secondary' : 'btn-danger');
                                echo "
                                    <td class='w-25'>
                                        <form action='data.php' method='POST' class='align-items-center d-flex width'>
                                            <input type='hidden' name='num' value='" . $num->num_rows . "'>
                                            <input type='hidden' name='type_restaurant_id' value='" . $row['type_of_restaurant_id'] . "'>
                                            <button type='submit' name='delete-type' class='btn " . $amount . " btn-sm ms-2 btn-no-wrap'>ลบ</button>
                                        </form>
                                    </td>
                                ";
                                
                                echo "</tr>";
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
