<?php 
session_start();
include ('../system/server.php');

if (!isset($_SESSION['id'])) {
    header('location: login.php');
    $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
}

if(isset($_POST['delete-cart'])){  
    unset($_SESSION['cart'][$_POST['id']]);

    header('location: cart.php');
}

if(isset($_POST['update-cart'])){
    foreach($_SESSION['cart'] as $productID => $productQty){
        $_SESSION['cart'][$productID] = $_POST['product'][$productID]['quantity'];
    }
    header('location: cart.php');
}

if(isset($_POST['check-out'])){
    $restaurant_id = $_SESSION['restaurant_id'];
    $customer_id = $_SESSION['id'];
    $grand_total = $_POST['grand-total'];
    $cart = $_SESSION['cart'];

    $sql = "INSERT INTO `order` (customer_id, restaurant_id, `status`, `total`) 
                        VALUES ('$customer_id', '$restaurant_id', 'WfR', '$grand_total')";
    if ($conn->query($sql) === TRUE) {
        $order_id = $conn->insert_id; // ดึง order_id ล่าสุด

        foreach ($cart as $productID => $productQty) {
            $food_id = $productID;
            $quantity = $productQty;

            $sql_food = "SELECT * FROM `food` WHERE `food_id` = $food_id";
            $result_food = $conn->query($sql_food);
            if($result_food->num_rows > 0){
                while($food = $result_food->fetch_assoc()){
                    $total = ($food['price'] - ($food['price'] * ($food['discount'] / 100))) * $quantity; //ราคาอาหารที่ลดด้วยส่วนลดแล้ว รวมราคาทั้งหมดกี่ชิ้น
                }
            }

            $sql = "INSERT INTO `order_item` (`order_id`, `food_id`, `quantity`, `price`) 
                                VALUES ('$order_id', '$food_id', '$quantity', '$total')";
            $conn->query($sql);
        }
    }
    unset($_SESSION['cart']);
    unset($_SESSION['restaurant_id']);
    header("location: index.php");
}

if(isset($_POST['edit-information'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $address = $_POST['address'];
    $email = $_POST['email'];
    $image_name = !empty($_FILES['image']['name']) ? $_FILES['image']['name'] : NULL;

    $unique_name = $image_name ? uniqid() . '_' . $image_name : NULL;

    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    if($unique_name == NULL){
        $sql = "UPDATE `customer` SET `username` = ?, `address_line1` = ?, `email` = ? WHERE `customer_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("ssss", $username, $address, $email, $id); //rd
        $stmt->execute(); //run
        move_uploaded_file($image_tmp, $image_location);
    }else{
        $sql = "UPDATE `customer` SET `username` = ?, `address_line1` = ?, `email` = ?, `profile` = ? WHERE `customer_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("sssss", $username, $address, $email, $unique_name, $id); //rd
        $stmt->execute(); //run
        move_uploaded_file($image_tmp, $image_location);
    }

    $stmt->close();
    $conn->close();
    header('Location: edit-information.php');
    exit();
}

if(isset($_POST['change-password'])){
    $id = $_POST['id'];
    $password = $_POST['password'];
    $new_password = $_POST['new-password'];
    $confirm_password = $_POST['confirm-password'];

    if ($new_password !== $confirm_password) {
        header('Location: edit-information.php');
        exit();
    }

    $passwordmd = md5($password);
    $new_passwordmd = md5($new_password);

    $query = "SELECT * FROM `customer` WHERE `customer_id` = '$id' AND `password` = '$passwordmd'" ;
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) < 1) {
        header('Location: edit-information.php');
        exit();
    }

    $sql = "UPDATE `customer` SET `password` = ? WHERE `customer_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $new_passwordmd, $id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: edit-information.php');
    exit();
}

if(isset($_POST['rev'])){
    $customer_id = $_POST['customer_id'];
    $restaurant_id = $_POST['restaurant_id'];
    $reviews = $_POST['reviews'];

    echo $reviews;

    $sql = "INSERT INTO `reviews`(`customer_id`, `restaurant_id`, `reviews`) VALUES(?,?,?)"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("sss", $customer_id, $restaurant_id, $reviews); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: restaurant.php?id=' . $restaurant_id . '');
    exit();

}   

if(isset($_POST['cancel-order'])){
    $order_id = $_POST['order_id'];
    $status = "CC";

    $sql = "SELECT * FROM `order` WHERE `order_id` = '$order_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        while($order = $result->fetch_assoc()){
            if($order['status'] != "WfR"){
                $_SESSION['error'] = "รายการนี้ถูกดำเนินการแล้ว!";
                header('Location: order.php');
                exit();
            }
        }
    }

    $sql = "UPDATE `order` SET `status` = ? WHERE `order_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $order_id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: order.php');
    exit();
}
?>