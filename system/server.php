<?php 

$servername = "localhost";
$username = "root";
$password = "";
$db_name = "delivery";

$conn = new mysqli($servername, $username, $password, $db_name);

function status($text){
    switch ($text) {
        case "WfR":
            return "กำลังหาคนขับ🏍️";
            break;
        case "WfRA":
            return "กำลังรอร้านอาหาร🍴";
            break;
        case "WfCOK":
            return "กำลังทำอาหาร🥘";
            break;
        case "GING":
            return "กำลังไปส่ง🛵";
            break;
        case "SUC":
            return "สำเร็จ!✔️";
            break;
        case "CC":
            return "ยกเลิก!❌";
            break;
        default:
            return "เกิดข้อผิดพลาด🚫❗";
            break;
    }
}

?>