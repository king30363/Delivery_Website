<?php 

session_start();
include ('../system/server.php');

if(isset($_POST["login"])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM `customer` WHERE `username` = '$username' AND `password` = md5('$password')";
    $result = $conn->query($query);

    if($result->num_rows == 1){
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $_SESSION['id'] = $row['customer_id'];
                $status = $row['status'];
            }
        }
        if ($status == "confirmed"){
            header("location: index.php");
            exit();
        }else {
            header("location: login.php");
            $_SESSION['error'] = "บัญชีของคุณยังไม่ได้รับการยืนยัน!";
            exit();
        }
    }else{
        header("location: login.php");
        $_SESSION['error'] = "ชื่อผู้ใช้หรือรหัสผ่านผิด!";
        exit();
    }
    $conn->close();
}

if(isset($_POST["reg"])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    $_SESSION['errors'] = array();

    if ($password != $confirmpassword) {
        array_push($_SESSION['errors'], "รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน");
    }

    $user_check_query = "SELECT * FROM `customer` WHERE `username` = '$username' OR `email` = '$email' LIMIT 1 ";
    $query = mysqli_query($conn, $user_check_query);
    $result = mysqli_fetch_assoc($query);

    if ($result) {
        if ($result['username'] === $username) {
            array_push($_SESSION['errors'], "ชื่อผู้ใช้ถูกใช้ไปแล้ว");
        }
        if ($result['email'] === $email) {
            array_push($_SESSION['errors'], "อีเมลถูกใช้ไปแล้ว");
        }
    }

    if (count($_SESSION['errors']) == 0) {
        $password_md = md5($password);

        $sql = "INSERT INTO `customer` (username, password, email, address_line1) VALUES ('$username', '$password_md', '$email', '$address')";
        mysqli_query($conn, $sql);
        $_SESSION['success'] = "ลงทะเบียนสำเร็จ!";
        header('location: login.php');
    } else {
        header('location: register.php');
    }
}

?>