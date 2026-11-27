<?php 

session_start();
include ('../system/server.php');

if (!isset($_SESSION['aid'])) {
    $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    header('location: login.php');
}

if(isset($_POST["login"])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM `admin` WHERE `username` = '$username' AND `password` = md5('$password')";
    $result = $conn->query($query);

    if($result->num_rows == 1){
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $_SESSION['aid'] = $row['admin_id'];
            }
        }  
        header("location: index.php");
        exit();
    }else{
        $_SESSION['error'] = "ชื่อผู้ใช้หรือรหัสผ่านผิด";
        header("location: login.php");
        exit();
    }
    $conn->close();
}

?>