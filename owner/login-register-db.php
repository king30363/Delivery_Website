<?php 

session_start();
include ('../system/server.php');

if(isset($_POST["login"])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM `owner` WHERE `username` = '$username' AND `password` = md5('$password')";
    $result = $conn->query($query);

    if($result->num_rows == 1){
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $_SESSION['owid'] = $row['owner_id'];
                $status = $row['status'];
            }
        }
        if ($status == "confirmed"){
            header("location: index.php");
            exit();
        }else {
            $_SESSION['error'] = "บัญชีนี้ยังไม่ได้การอนุญาต";
            header("location: login.php");
            exit();
        }
    }else{
        $_SESSION['error'] = "ชื่อผู้ใช้หรือรหัสผ่านผิด";
        header("location: login.php");
        exit();
    }
    $conn->close();
}

if(isset($_POST["reg"])){
    $username = $_POST['username'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];

    $_SESSION['errors'] = array();

    if ($password != $confirmpassword) {
        array_push ($_SESSION['errors'], "รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน");
    }

    $user_check_query = "SELECT * FROM `owner` WHERE `username` = '$username' OR `email` = '$email' LIMIT 1 ";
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

        $sql = "INSERT INTO `owner` (username, name, lastname, password, email) VALUES ('$username', '$name', '$lastname', '$password_md', '$email')";
        mysqli_query($conn, $sql);
        $_SESSION['success'] = "ลงทะเบียนสำเร็จ!";
        header('location: login.php');
    } else {
        header('location: register.php');
    }
}

?>