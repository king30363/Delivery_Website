<?php 
    session_start();
    include ('../system/server.php');

    if (!isset($_SESSION['id'])) {
        header('location: login.php');
        $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
    }

    if(isset($_GET['id'])){
        if(!isset($_SESSION['cart'][$_GET['id']])){
            $_SESSION['cart'][$_GET['id']] = 1;
        }else{
            $_SESSION['cart'][$_GET['id']] += 1;
        }
    }

    header('Location: restaurant.php?id=' . $_SESSION['restaurant_id']);
    unset($_SESSION['restaurant_id']);

?>