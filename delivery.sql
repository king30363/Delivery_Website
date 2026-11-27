-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 27, 2026 at 08:07 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `delivery`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(11) NOT NULL,
  `profile` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `username`, `password`, `email`, `phone`, `profile`) VALUES
(4, 'Admin', '81dc9bdb52d04dc20036dbd8313ed055', 'admin@gmail.com', '0934307672', '67a03ecd120bd_Logo.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `customer_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile` varchar(255) NOT NULL DEFAULT 'default_profile.jpg',
  `address_line1` text DEFAULT NULL,
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'verification'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`customer_id`, `username`, `password`, `email`, `profile`, `address_line1`, `date`, `status`) VALUES
(15, 'Admin', '81dc9bdb52d04dc20036dbd8313ed055', 'admin@gmail.com', '67a03f5e60f8e_Logo.jpg', 'บ้านเลขที่ 48 หมู่ 6 ซอย เชรนครินทร์ หมู่บ้านอริยะวรรณฮิลล์การ์เด้นนนนนนน', '2025-02-03 10:59:48', 'confirmed'),
(17, 'King30363', '81dc9bdb52d04dc20036dbd8313ed055', 'kkunakorn.kongpradit@gmail.com', 'default_profile.jpg', 'asdasd', '2026-06-20 22:33:02', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `food`
--

CREATE TABLE `food` (
  `food_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name_food` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(100) NOT NULL DEFAULT 'default_food.jpg',
  `discount` int(11) DEFAULT NULL,
  `food_type_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food`
--

INSERT INTO `food` (`food_id`, `restaurant_id`, `name_food`, `price`, `image`, `discount`, `food_type_id`) VALUES
(51, 36, 'ข้าวต้ม', 40, '67a04051cc500_OIP (7).jpg', 0, 59),
(52, 36, 'เซ็ตติ่มอิ่มคุ้ม', 80, '67a040e07a448_OIP (8).jpg', 0, 60),
(53, 37, 'ซกเล็ก', 30, '67a964ce3b3c4_maxresdefault.jpg', 0, 61),
(54, 37, 'แจ่วขม', 20, '67a96568d15b0_Moo14.jpg', 0, 64),
(55, 37, 'แกงเห็ด', 80, '67a965deb9763_แกงเห็ดรวมปลาร้า-01.jpg', 3, 65),
(56, 38, 'แกงส้ม', 60, '67a970c6e3c18_th.jpg', 0, 66),
(57, 38, 'แกงไตปลา', 60, '67a9717611948_OIP (9).jpg', 0, 66),
(58, 38, 'สะตอผัดกระปิกุ้งสด', 50, '67a971df8ee7c_45c0f0b3d01beb9459018f60af68a952.jpg', 0, 67),
(59, 39, 'ผัดเครื่องแกงหมูกรอบไข่ดาว', 80, '67a975aa3f01d_106066705_3945531828821777_3702336915062279485_n.jpg', 0, 70),
(60, 39, 'ข้าวผัดกุนเชียง', 50, '67a975c144953_รูป-หลัก-ของ-สูตร-ข้าวผัดกุนเชียง.jpg', 0, 70),
(61, 39, 'ข้าวราดผัดกะปิหมูสามชั้น', 60, '67a975dc0f062_1f0ef76c833748ff9fe2facbd5ab9ffd-1024x768-1.jpg', 0, 70),
(62, 39, 'ข้าวผัดกะเพราไข่ดาว', 50, '67a975f3aec04_photo-1024x538.jpg', 0, 70),
(63, 39, 'ข้าวผัดผักบุ้งหมูกรอบ กุนเชียงทอด', 60, '67a9761dde5b4_5-1.jpg', 0, 70);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `order_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `restaurant_id` int(11) DEFAULT NULL,
  `rider_id` int(11) DEFAULT NULL,
  `status` varchar(150) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`order_id`, `customer_id`, `restaurant_id`, `rider_id`, `status`, `total`, `date`) VALUES
(68, 15, 37, NULL, 'CC', 128, '2025-02-11 14:10:23'),
(70, 15, 36, 9, 'CC', 200, '2025-02-11 15:24:10'),
(71, 15, 36, 9, 'SUC', 120, '2026-04-30 20:59:34'),
(72, 15, 36, NULL, 'CC', 80, '2026-06-20 23:03:25');

-- --------------------------------------------------------

--
-- Table structure for table `order_item`
--

CREATE TABLE `order_item` (
  `order_item_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `food_id` int(11) DEFAULT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_item`
--

INSERT INTO `order_item` (`order_item_id`, `order_id`, `food_id`, `price`, `quantity`) VALUES
(105, 68, 53, 30, 1),
(106, 68, 54, 20, 1),
(107, 68, 55, 78, 1),
(108, 69, 51, 40, 1),
(109, 69, 52, 80, 1),
(110, 70, 51, 200, 5),
(111, 71, 51, 40, 1),
(112, 71, 52, 80, 1),
(113, 72, 52, 80, 1);

-- --------------------------------------------------------

--
-- Table structure for table `owner`
--

CREATE TABLE `owner` (
  `owner_id` int(11) NOT NULL,
  `username` varchar(150) NOT NULL,
  `name` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile` varchar(255) DEFAULT 'default_profile.jpg',
  `date` datetime NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'verification'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `owner`
--

INSERT INTO `owner` (`owner_id`, `username`, `name`, `lastname`, `password`, `email`, `profile`, `date`, `status`) VALUES
(18, 'Admin', 'ผู้ดูแลระบบ', 'ทดสอบ', '81dc9bdb52d04dc20036dbd8313ed055', 'admin@gmail.com', '67a040edce57c_Logo.jpg', '2025-02-03 11:02:05', 'confirmed'),
(19, 'แมวอีสาน', 'อีซี่', 'มากๆ', '81dc9bdb52d04dc20036dbd8313ed055', 'EZ@gmail.com', '67a96628c895f_403398502_663106502695676_4443640492244314686_n.jpg', '2025-02-10 09:09:17', 'confirmed'),
(20, 'Restaurant', 'ธรรม', 'กระตุกจิต', '81dc9bdb52d04dc20036dbd8313ed055', 'tumgatugjit@gmail.com', 'default_profile.jpg', '2025-02-10 09:47:58', 'confirmed'),
(21, 'KItsune', 'kutsune', 'narrative', '81dc9bdb52d04dc20036dbd8313ed055', 'narrative@gmail.com', 'default_profile.jpg', '2025-02-10 10:38:27', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant`
--

CREATE TABLE `restaurant` (
  `restaurant_id` int(11) NOT NULL,
  `restaurant_name` varchar(100) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `address_line1` text DEFAULT NULL,
  `type_of_restaurant_id` int(11) NOT NULL,
  `cover_image` varchar(255) NOT NULL DEFAULT 'default_cover_restaurant.jpg',
  `date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurant`
--

INSERT INTO `restaurant` (`restaurant_id`, `restaurant_name`, `owner_id`, `address_line1`, `type_of_restaurant_id`, `cover_image`, `date`) VALUES
(36, 'ร้านผู้ดูแลระบบ', 18, 'บ้านเลขที่ 48 หมู่ 6 ซอย เชรนครินทร์ หมู่บ้านอริยะวรรณฮิลล์การ์เด้น', 28, '67a0401c1ba52_OIP (7).jpg', '2025-02-03 11:03:40'),
(37, 'ร้านแทนคุณ', 19, '123/4 หมู่ 5 ตำบลมะขามเตี้ย อำเภอเมืองสุราษฎร์ธานี จังหวัดสุราษฎร์ธานี 84000', 20, '67a9645f0d41e_maxresdefault.jpg', '2025-02-10 09:28:47'),
(38, 'ร้านชัยวัชฒ์', 20, '56/78 หมู่ 2 ตำบลท่าทองใหม่ อำเภอกาญจนดิษฐ์ จังหวัดสุราษฎร์ธานี 84160', 21, '67a96eede9348_th.jpg', '2025-02-10 10:13:49'),
(39, 'ร้านอาหารของ KItsune', 21, '98/12 ซอยเทศบาล 3 ถนนตลาดใหม่ ตำบลตลาด อำเภอเมืองสุราษฎร์ธานี จังหวัดสุราษฎร์ธานี 84000', 25, '67a9758008b50_106066705_3945531828821777_3702336915062279485_n.jpg', '2025-02-10 10:41:52');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `reviews_id` int(11) NOT NULL,
  `customer_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `reviews` text NOT NULL,
  `date_reviews` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`reviews_id`, `customer_id`, `restaurant_id`, `reviews`, `date_reviews`) VALUES
(12, 15, 37, 'จ๊วดๆป๊าด!', '2025-02-16 04:49:57'),
(13, 15, 38, 'ดีๆๆๆ', '2025-02-16 04:49:57'),
(14, 15, 38, 'ผ่าน', '2025-02-16 04:49:57'),
(15, 15, 38, 'ห๋า', '2025-02-16 04:49:57'),
(16, 15, 38, 'gai', '2025-02-16 04:50:17'),
(17, 15, 36, 'หรอย', '2025-02-16 04:51:05');

-- --------------------------------------------------------

--
-- Table structure for table `rider`
--

CREATE TABLE `rider` (
  `rider_id` int(11) NOT NULL,
  `username` varchar(150) NOT NULL,
  `name` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `profile` varchar(255) NOT NULL DEFAULT 'default_profile.jpg',
  `date` datetime DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'verification'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rider`
--

INSERT INTO `rider` (`rider_id`, `username`, `name`, `lastname`, `password`, `email`, `profile`, `date`, `status`) VALUES
(9, 'Admin', 'ผู้ดูแลระบบ', 'ทดสอบ', '81dc9bdb52d04dc20036dbd8313ed055', 'admin@gmail.com', '67a04175ecc98_Logo.jpg', '2025-02-03 11:08:28', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `type of food`
--

CREATE TABLE `type of food` (
  `food_type_id` int(11) NOT NULL,
  `restaurant_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type of food`
--

INSERT INTO `type of food` (`food_type_id`, `restaurant_id`, `name`) VALUES
(59, 36, 'ข้าวต้ม'),
(60, 36, 'ติ่มซำ'),
(61, 37, 'ลาบดิบ'),
(62, 37, 'ลาบสุก'),
(63, 37, 'ส้มตำ'),
(64, 37, 'แจ่ว'),
(65, 37, 'แกง'),
(66, 38, 'แกง'),
(67, 38, 'ผัด'),
(68, 38, 'ต้ม'),
(69, 38, 'นึ่ง'),
(70, 39, 'ผัด'),
(71, 39, 'ก๋วยเตี๋ยว'),
(72, 39, 'ข้าว');

-- --------------------------------------------------------

--
-- Table structure for table `type restaurant`
--

CREATE TABLE `type restaurant` (
  `type_of_restaurant_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type restaurant`
--

INSERT INTO `type restaurant` (`type_of_restaurant_id`, `name`) VALUES
(20, 'ร้านอาหารอีสาน'),
(21, 'ร้านอาหารใต้'),
(22, 'ร้านอาหารไทย'),
(23, 'ร้านอาหารเหนือ'),
(24, 'ร้านเครื่องดื่ม'),
(25, 'ร้านอาหารตามสั่ง'),
(26, 'ร้านอาหารเช้า'),
(27, 'ร้านอาหารลาว'),
(28, 'ร้านอาหารเช้า'),
(29, 'ร้านติ่มซำ');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `food`
--
ALTER TABLE `food`
  ADD PRIMARY KEY (`food_id`);

--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `order_item`
--
ALTER TABLE `order_item`
  ADD PRIMARY KEY (`order_item_id`);

--
-- Indexes for table `owner`
--
ALTER TABLE `owner`
  ADD PRIMARY KEY (`owner_id`);

--
-- Indexes for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD PRIMARY KEY (`restaurant_id`),
  ADD KEY `Owner_ID` (`owner_id`),
  ADD KEY `Type_of_Restaurant_ID` (`type_of_restaurant_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`reviews_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `restaurant_id` (`restaurant_id`);

--
-- Indexes for table `rider`
--
ALTER TABLE `rider`
  ADD PRIMARY KEY (`rider_id`);

--
-- Indexes for table `type of food`
--
ALTER TABLE `type of food`
  ADD PRIMARY KEY (`food_type_id`);

--
-- Indexes for table `type restaurant`
--
ALTER TABLE `type restaurant`
  ADD PRIMARY KEY (`type_of_restaurant_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `customer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `food`
--
ALTER TABLE `food`
  MODIFY `food_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `order_item`
--
ALTER TABLE `order_item`
  MODIFY `order_item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=114;

--
-- AUTO_INCREMENT for table `owner`
--
ALTER TABLE `owner`
  MODIFY `owner_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `restaurant`
--
ALTER TABLE `restaurant`
  MODIFY `restaurant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `reviews_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `rider`
--
ALTER TABLE `rider`
  MODIFY `rider_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `type of food`
--
ALTER TABLE `type of food`
  MODIFY `food_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `type restaurant`
--
ALTER TABLE `type restaurant`
  MODIFY `type_of_restaurant_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `restaurant`
--
ALTER TABLE `restaurant`
  ADD CONSTRAINT `Owner_ID` FOREIGN KEY (`owner_id`) REFERENCES `owner` (`owner_id`),
  ADD CONSTRAINT `Type_of_Restaurant_ID` FOREIGN KEY (`type_of_restaurant_id`) REFERENCES `type restaurant` (`type_of_restaurant_id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customer` (`customer_id`),
  ADD CONSTRAINT `restaurant_id` FOREIGN KEY (`restaurant_id`) REFERENCES `restaurant` (`restaurant_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
