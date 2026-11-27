<?php 

session_start();
include ('../system/server.php');

if (!isset($_SESSION['rid'])) {
    header('location: login.php');
    $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
}

if(isset($_POST['edit-information'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $image_name = $_FILES['image']['name'] ? $_FILES['image']['name'] : NULL;

    $_SESSION['errors'] = array();

    $unique_name = $image_name ? uniqid() . '_' . $image_name : NULL;

    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    $user_check_query = "SELECT * FROM `rider` WHERE (`username` = '$username' OR `email` = '$email') AND `rider_id` != '$id' LIMIT 1 ";
    $query = mysqli_query($conn, $user_check_query);
    $result = mysqli_fetch_assoc($query);
    if($result){
        if ($result['username'] === $username) {
            array_push($_SESSION['errors'], "ชื่อผู้ใช้ถูกใช้ไปแล้ว");
            $conn->close();
            header('Location: index.php');
            exit();
        }
        if ($result['email'] === $email) {
            array_push($_SESSION['errors'], "อีเมลถูกใช้ไปแล้ว");
            $conn->close();
            header('Location: index.php');
            exit();
        }
    }

    if($unique_name == NULL){
        $sql = "UPDATE `rider` SET `username` = ?, `name` = ?, `lastname` = ?, `email` = ? WHERE `rider_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("sssss", $username, $name, $lastname, $email, $id); //rd
        $stmt->execute(); //run
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ!";
        move_uploaded_file($image_tmp, $image_location);
    }else{
        $sql = "UPDATE `rider` SET `username` = ?, `name` = ?, `lastname` = ?, `email` = ?, `profile` = ? WHERE `rider_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("ssssss", $username, $name, $lastname, $email, $unique_name, $id); //rd
        $stmt->execute(); //run
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ!";
        move_uploaded_file($image_tmp, $image_location);
    }

    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit();
}

if(isset($_POST['change-password'])){
    $id = $_POST['id'];
    $password = $_POST['password'];
    $new_password = $_POST['new-password'];
    $confirm_password = $_POST['confirm-password'];

    if ($new_password !== $confirm_password) {
        header('Location: index.php');
        exit();
    }

    $passwordmd = md5($password);
    $new_passwordmd = md5($new_password);

    $query = "SELECT * FROM `rider` WHERE `rider_id` = '$id' AND `password` = '$passwordmd'" ;
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) < 1) {
        header('Location: index.php');
        exit();
    }

    $sql = "UPDATE `rider` SET `password` = ? WHERE `rider_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $new_passwordmd, $id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit();
}

if(isset($_GET['order_id'], $_GET['rider_id'])){
    $order_id = $_GET['order_id'];
    $rider_id = $_GET['rider_id'];
    $status = "WfRA";

    $query = "SELECT `status` FROM `order` WHERE `order_id` = '$order_id'" ;
    $result = $conn->query($query);
    while($status_order = $result->fetch_assoc()){
        $st = $status_order['status'];
    }
    if($st != "WfR"){
        $_SESSION['error'] = "รายการนี้ถูกรับไปแล้ว";
        header('Location: order.php');
        exit();
    }else{
        $sql = "UPDATE `order` SET `rider_id` = ?, `status` = ? WHERE `order_id` = ?"; //sql

        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("sss", $rider_id, $status, $order_id); //rd
        $stmt->execute(); //run
    
        $stmt->close();
        $conn->close();
        header('Location: receive.php');
        exit();
    }
}

if(isset($_GET['order_id_suc'])){
    $order_id = $_GET['order_id_suc'];
    $status = "SUC";

    $sql = "UPDATE `order` SET `status` = ? WHERE `order_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $order_id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: order-history.php');
    exit();
}

?>