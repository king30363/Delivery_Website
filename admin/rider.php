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
<body class="bg-success bg-opacity-25" style="background-image: url('../image/bg-web-rider.png');">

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
        <h2 class="text-center text-dark mb-4">ผู้ส่งอาหาร</h2>
        
        <!-- Table -->
        <div class="card shadow">
            <div class="card-header">
                รายละเอียดเกี่ยวกับผู้ส่งอาหาร
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead class="table-success">
                        <tr>
                            <th>#</th>
                            <th>ชื่อผู้ใช้</th>
                            <th>ชื่อ</th>
                            <th>อีเมล</th>
                            <th>วันที่</th>
                            <th>ดำเนินการ</th>
                            <th>ดูเพิ่มเติม</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php 
                        $sql = "SELECT * FROM `rider`";
                        $result = $conn->query($sql);

                        if($result->num_rows > 0){
                            while($row = $result->fetch_assoc()){
                                echo "
                                    <tr>
                                        <td>" . $row['rider_id'] . "</td>
                                        <td>" . $row['username'] . "</td>
                                        <td>" . $row['name'] . " " . $row['lastname'] . "</td>
                                        <td>" . $row['email'] . "</td>
                                        <td>" . $row['date'] . "</td>
                                ";

                                echo "
                                    <td>
                                        <form action='data.php' method='POST' class='align-items-center d-flex width'>
                                            <select class='form-select w-50' name='status'>
                                                <option value='verification' " . ($row['status'] == 'verification' ? 'selected' : '') . ">รอยืนยัน</option>
                                                <option value='confirmed' " . ($row['status'] == 'confirmed' ? 'selected' : '') . ">ยืนยันแล้ว</option>
                                                <option value='cancel' " . ($row['status'] == 'cancel' ? 'selected' : '') . ">ยกเลิก</option>
                                            </select>
                                            <input type='hidden' name='rider_id' value='" . $row['rider_id'] . "'>
                                            <button type='submit' name='update-rider' class='btn btn-primary btn-sm ms-2 btn-no-wrap'>อัพเดต</button>
                                        </form>
                                    </td>
                                ";

                                echo "
                                    <td>
                                        <form action='more-info-rider.php' method='POST' class='align-items-center d-flex'> 
                                            <input type='hidden' name='rider_id' value='" . $row['rider_id'] . "'>
                                            <button type='submit' name='more-info' class='btn btn-primary btn-sm ms-2'>ดูเพิ่มเติม</button>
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
