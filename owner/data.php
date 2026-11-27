<?php 

session_start();
include ('../system/server.php');

if (!isset($_SESSION['owid'])) {
    header('location: login.php');
    $_SESSION['error'] = "คุณต้องเข้าสู่ระบบก่อน!";
}

if(isset($_POST['insert-restaurant'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $type_id = $_POST['type'];
    $image_name = $_FILES['cover_image']['name'];

    $unique_name = uniqid() . '_' . $image_name;

    $image_tmp = $_FILES['cover_image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    $sql = "INSERT INTO `restaurant`(`owner_id`, `restaurant_name`, `address_line1`, `type_of_restaurant_id`, `cover_image`) VALUE(?,?,?,?,?)";

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("sssss", $id, $name, $address, $type_id, $unique_name); //rd
    $stmt->execute(); //run

    move_uploaded_file($image_tmp, $image_location);
    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit();
}

if(isset($_POST['edit-restaurant'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $address = $_POST['address'];
    $type_id = $_POST['type'];
    $image_name = !empty($_FILES['cover_image']['name']) ? $_FILES['cover_image']['name'] : NULL;

    $unique_name = $image_name ? uniqid() . '_' . $image_name : NULL;

    $image_tmp = $_FILES['cover_image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    if($unique_name == NULL){
        $sql = "UPDATE `restaurant` SET `restaurant_name` = ?, `address_line1` = ?, `type_of_restaurant_id` = ? WHERE `restaurant_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("ssss", $name, $address, $type_id, $id); //rd
        $stmt->execute(); //run
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ!";
        move_uploaded_file($image_tmp, $image_location);
    }else{
        $sql = "UPDATE `restaurant` SET `restaurant_name` = ?, `address_line1` = ?, `type_of_restaurant_id` = ?, `cover_image` = ? WHERE `restaurant_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("sssss", $name, $address, $type_id, $unique_name, $id); //rd
        $stmt->execute(); //run
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ!";
        move_uploaded_file($image_tmp, $image_location);
    }

    $stmt->close();
    $conn->close();
    header('Location: restaurant.php');
    exit();
}

if(isset($_POST['insert-restaurant-type'])){
    $id = $_POST['id'];
    $name = $_POST['name'];

    $sql = "INSERT INTO `type of food` (`restaurant_id`, `name`) VALUES (?, ?)";

    $stmt = $conn->prepare($sql); //set stmt

    $stmt->bind_param("ss", $id, $name); //rd
    $stmt->execute(); //run    
    $_SESSION['success-type'] = "เพิ่มประเภทร้านอาหารสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: restaurant.php#insert-type');
    exit();
}

if(isset($_POST['delete-type-food'])){
    $id = $_POST['id'];
    $num = $_POST['num'];

    if($num > 0){
        $_SESSION['error-type'] = "ลบประเภทร้านอาหารที่ถูกใช้งานแล้วไม่ได้!";
        header('Location: restaurant.php#insert-type');
        exit();
    }

    $sql = "DELETE FROM `type of food` WHERE `food_type_id` = ?";

    $stmt = $conn->prepare($sql); //set stmt

    $stmt->bind_param("s", $id); //rd
    $stmt->execute(); //run    
    $_SESSION['success-type'] = "ลบประเภทอาหารสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: restaurant.php#insert-type');
    exit();
}

if(isset($_POST['edit-information'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $name = $_POST['name'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $image_name = !empty($_FILES['image']['name']) ? $_FILES['image']['name'] : NULL;

    $_SESSION['errors'] = array();

    $unique_name = $image_name ? uniqid() . '_' . $image_name : NULL;

    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    $user_check_query = "SELECT * FROM `owner` WHERE (`username` = '$username' OR `email` = '$email') AND `owner_id` != '$id' LIMIT 1 ";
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
        $sql = "UPDATE `owner` SET `username` = ?, `name` = ?, `lastname` = ?, `email` = ? WHERE `owner_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("sssss", $username, $name, $lastname, $email, $id); //rd
        $stmt->execute(); //run
        $stmt->close();
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ!";
        move_uploaded_file($image_tmp, $image_location);
    }else{
        $sql = "UPDATE `owner` SET `username` = ?, `name` = ?, `lastname` = ?, `email` = ?, `profile` = ? WHERE `owner_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("ssssss", $username, $name, $lastname, $email, $unique_name, $id); //rd
        $stmt->execute(); //run
        $stmt->close();
        $_SESSION['success'] = "แก้ไขข้อมูลสำเร็จ!";
        move_uploaded_file($image_tmp, $image_location);
    }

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
        $_SESSION['error'] = "รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน!";
        header('Location: index.php');
        exit();
    }

    $passwordmd = md5($password);
    $new_passwordmd = md5($new_password);

    $query = "SELECT * FROM `owner` WHERE `owner_id` = '$id' AND `password` = '$passwordmd'" ;
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) < 1) {
        $_SESSION['error'] = "รหัสผ่านผิด!";
        header('Location: index.php');
        exit();
    }

    $sql = "UPDATE `owner` SET `password` = ? WHERE `owner_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $new_passwordmd, $id); //rd
    $stmt->execute(); //run
    $_SESSION['success'] = "เปลี่ยนรหัสผ่านสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: index.php');
    exit();
}

if(isset($_POST['insert-menu'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $image_name = $_FILES['image']['name'];

    $unique_name = uniqid() . '_' . $image_name;

    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    $sql = "INSERT INTO `food`(`restaurant_id`, `name_food`, `food_type_id`, `price`, `discount`, `image`) VALUE(?,?,?,?,?,?)";

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ssssss", $id, $name, $type, $price, $discount, $unique_name); //rd
    $stmt->execute(); //run
    move_uploaded_file($image_tmp, $image_location);
    $_SESSION['success'] = "เพิ่มรายการอาหารสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: manage-food-items.php');
    exit();

}

if(isset($_POST['edit-menu'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $type = $_POST['type'];
    $price = $_POST['price'];
    $discount = $_POST['discount'];
    $image_name = $_FILES['image']['name'] ? $_FILES['image']['name'] : NULL;

    $unique_name = $image_name ? uniqid() . '_' . $image_name : NULL;

    $image_tmp = $_FILES['image']['tmp_name'];
    $folder = '../image/';
    $image_location = $folder . $unique_name;

    if($unique_name == NULL){
        $sql = "UPDATE `food` SET `name_food` = ?, `food_type_id` = ?, `price` = ?, `discount` = ? WHERE `food_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("sssss", $name, $type, $price, $discount, $id); //rd
        $stmt->execute(); //run
        move_uploaded_file($image_tmp, $image_location);
    }else{
        $sql = "UPDATE `food` SET `name_food` = ?, `food_type_id` = ?, `price` = ?, `discount` = ?, `image` = ? WHERE `food_id` = ?";
        $stmt = $conn->prepare($sql); //set stmt
        $stmt->bind_param("ssssss", $name, $type, $price, $discount, $unique_name, $id); //rd
        $stmt->execute(); //run
        move_uploaded_file($image_tmp, $image_location);
    }

    $stmt->close();
    $conn->close();
    $_SESSION['success'] = "แก้ไขรายการอาหารสำเร็จ!";
    header('Location: manage-food-items.php');
    exit();

}

if(isset($_POST['delete-menu'])){
    $id = $_POST['id'];

    $sql = "DELETE FROM `food` WHERE `food_id` = ?";

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("s", $id); //rd
    $stmt->execute(); //run
    $_SESSION['success'] = "ลบรายการอาหารสำเร็จ!";
    $stmt->close();
    $conn->close();
    header('Location: manage-food-items.php');
    exit();
}

if(isset($_GET['order_id'])){
    $order_id = $_GET['order_id'];
    $status = "WfCOK";

    $sql = "UPDATE `order` SET `status` = ? WHERE `order_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $order_id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: order.php');
    exit();
}

if(isset($_GET['order_id_cook'])){
    $order_id = $_GET['order_id_cook'];
    $status = "GING";

    $sql = "UPDATE `order` SET `status` = ? WHERE `order_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $order_id); //rd
    $stmt->execute(); //run

    $stmt->close();
    $conn->close();
    header('Location: order-history.php');
    exit();
}

if(isset($_POST['cancel-order'])){
    $order_id = $_POST['order_id'];
    $status = "CC";

    $sql = "SELECT * FROM `order` WHERE `order_id` = '$order_id'";
    $result = $conn->query($sql);
    if($result->num_rows > 0){
        while($order = $result->fetch_assoc()){
            if($order['status'] != "WfRA"){
                $_SESSION['error'] = "คุณได้รับรายการนี้มาแล้ว!";
                header('Location: order.php');
                exit();
            }
        }
    }

    $sql = "UPDATE `order` SET `status` = ? WHERE `order_id` = ?"; //sql

    $stmt = $conn->prepare($sql); //set stmt
    $stmt->bind_param("ss", $status, $order_id); //rd
    $stmt->execute(); //run
    $_SESSION['error'] = "ปฎิเสธรายการนี้แล้ว!";
    $stmt->close();
    $conn->close();
    header('Location: order-history.php');
    exit();
}

?>