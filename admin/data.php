<?php 
session_start();
include('../system/server.php');

if (!isset($_SESSION['aid'])) {
    $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    header('location: login.php');
}

if(isset($_POST['update-user'])){
    $id = $_POST['customer_id'];
    $status = $_POST['status'];

    $sql = "UPDATE `customer` SET `status` = ? WHERE customer_id = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    $_SESSION['success'] = "อัพเดตผู้ใช้สำเร็จ!";
    header('Location: index.php');
    exit();
}

if(isset($_POST['update-rider'])){
    $id = $_POST['rider_id'];
    $status = $_POST['status'];

    $sql = "UPDATE `rider` SET `status` = ? WHERE rider_id = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    $_SESSION['success'] = "อัพเดตผู้ใช้สำเร็จ!";
    header('Location: rider.php');
    exit();
}

if(isset($_POST['update-restaurant'])){
    $id = $_POST['owner_id'];
    $status = $_POST['status'];

    $sql = "UPDATE `owner` SET `status` = ? WHERE `owner_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    $_SESSION['success'] = "อัพเดตผู้ใช้สำเร็จ!";
    header('Location: restaurant.php');
    exit();
}

if(isset($_POST['delete-type'])){
    $id = $_POST['type_restaurant_id'];
    $num = $_POST['num'];

    if($num > 0){
        $_SESSION['errors'] = "ลบประเภทร้านอาหารที่ถูกใช้งานแล้วไม่ได้!";
        header('Location: restaurant-type.php');
        exit();
    }

    $sql = "DELETE FROM `type restaurant` WHERE `type_of_restaurant_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("s", $id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    $_SESSION['success'] = "ลบสำเร็จ!";
    header('Location: restaurant-type.php');
    exit();
}

if(isset($_POST['edit-information'])){
    $id = $_POST['admin_id'];
    $username = $_POST['username'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $sql = "UPDATE `admin` SET `username` = ?, `email` = ?, `phone` = ? WHERE `admin_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ssss", $username, $email, $phone, $id); //rd
    $stmt->execute(); //run
    $_SESSION['success'] = "แก้ไขข้อมูลส่วนตัวสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit();
}

if(isset($_POST['change-password'])){
    $id = $_POST['admin_id'];
    $password = $_POST['password'];
    $new_password = $_POST['new-password'];
    $confirm_password = $_POST['confirm-password'];

    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = "รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน!";
        header('Location: index.php');
        exit();
    }

    $passwordmd = md5($password);
    $new_passwordmd = md5($new_password);

    $query = "SELECT * FROM `admin` WHERE `admin_id` = '$id' AND `password` = '$passwordmd'" ;
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) < 1) {
        $_SESSION['errors'] = "รหัสผ่านผิด!";
        header('Location: index.php');
        exit();
    }

    $sql = "UPDATE `admin` SET `password` = ? WHERE `Admin_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $new_passwordmd, $id); //rd
    $stmt->execute(); //run
    $_SESSION['success'] = "เปลี่ยนรหัสผ่านสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit();
}

if(isset($_POST['upload-profile-admin'])){
    $id = $_POST['admin_id'];
    $image_name = $_FILES['profile_picture']['name'];

    $unique_name = uniqid() . '_' . $image_name;

    $pictrue_tmp = $_FILES['profile_picture']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    $sql = "UPDATE `admin` SET `profile` = ? WHERE `admin_id` = ?";

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $unique_name, $id); //rd
    $stmt->execute(); //run

    if($sql){
        $_SESSION['success'] = "เปลี่ยนรูปโปรไฟล์สำเร็จ!";
        move_uploaded_file($pictrue_tmp, $image_location);
        header("location: index.php");
    }else {
        $_SESSION['errors'] = "เปลี่ยนรูปโปรไฟล์ไม่สำเร็จ!";
        header("location: index.php");
    }

}

if(isset($_POST['insert-restaurant-type'])){
    $name = $_POST['name'];

    $sql = "INSERT INTO `type restaurant`(`name`) VALUES(?)"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("s", $name); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    $_SESSION['success'] = "เพิ่มข้อมูลสำเร็จ!";
    header('Location: restaurant-type.php');
    exit();
}

?>