-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 12, 2023 at 02:42 PM
-- Server version: 8.0.31
-- PHP Version: 8.0.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ql_dienthoai`
--

-- --------------------------------------------------------

--
-- Table structure for table `ctdh`
--

DROP TABLE IF EXISTS `ctdh`;
CREATE TABLE IF NOT EXISTS `ctdh` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `MaDH` int DEFAULT NULL,
  `MaDT` int DEFAULT NULL,
  `SL` int DEFAULT NULL,
  `ThanhTien` double DEFAULT NULL,
  PRIMARY KEY (`ID`),
  KEY `SoHD` (`MaDH`),
  KEY `MaDT` (`MaDT`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `ctdh`
--

INSERT INTO `ctdh` (`ID`, `MaDH`, `MaDT`, `SL`, `ThanhTien`) VALUES
(24, 38, 69, 1, 19989000),
(30, 43, 66, 1, 5140000),
(31, 43, 71, 1, 37990000),
(32, 44, 41, 2, 5690000);

-- --------------------------------------------------------

--
-- Table structure for table `dienthoai`
--

DROP TABLE IF EXISTS `dienthoai`;
CREATE TABLE IF NOT EXISTS `dienthoai` (
  `MaDT` int NOT NULL AUTO_INCREMENT,
  `Image` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `TenDT` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `MaHang` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Chip` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Ram` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Rom` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Pin` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Gia` double DEFAULT NULL,
  PRIMARY KEY (`MaDT`),
  KEY `MaHang` (`MaHang`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `dienthoai`
--

INSERT INTO `dienthoai` (`MaDT`, `Image`, `TenDT`, `MaHang`, `Chip`, `Ram`, `Rom`, `Pin`, `Gia`) VALUES
(1, 'SSA04.jpg', 'SamSung Galaxy A04', 'SS', 'MediaTek Helio P35', '3 GB', '32 GB', '5000 mAh', 2589000),
(2, 'SSA14LTE.jpg', 'SamSung Galaxy A14 LTE', 'SS', 'MediaTek Dimensity 700', '4 GB', '128 GB', '5000 mAh', 4490000),
(3, 'oppoA16.jpg', 'Oppo A16 ', 'OP', 'MediaTek Helio G35', '3 GB', '32 GB', '5000mAh', 2790000),
(4, 'oppoA17.jpg', 'Oppo A17 ', 'OP', 'MediaTek Helio G35', '4 GB', '64 GB', '5000 mAh', 3990000),
(5, 'SSA34.jpg', 'SamSung Galaxy A34 5G', 'SS', 'Dimensity 1080', '8 GB', '128 GB', '5000 mAh', 8489000),
(6, 'oppoA54.jpg', 'Oppo A54 ', 'OP', 'MediaTek Helio P35', '4 GB', '128 GB', '5000 mAh', 3990000),
(7, 'oppoA57.jpg', 'Oppo A57 ', 'OP', 'MediaTek Helio G35', '4 GB', '64 GB', ' 5000 mAh', 4590000),
(8, 'SSA73.jpg', 'SamSung Galaxy A73 5G', 'SS', 'Snapdragon 778G 5G', '8 GB', '128 GB', '5000 mAh', 10690000),
(9, 'oppoA95.jpg', 'Oppo A95 ', 'OP', 'Snapdragon 662', '8 GB', '128 GB', '5000 mAh', 5490000),
(10, 'ip11.jpg', 'Iphone 11', 'AP', 'Apple A13 Bionic', '4 GB', '64 GB', '3110 mAh', 10999000),
(11, 'ip11pro.jpg', 'Iphone 11 Pro', 'AP', 'Apple A13 Bionic', '4 GB', '64 GB', '3046 mAh', 15750000),
(12, 'ip11promax.jpg', 'Iphone 11 Pro Max', 'AP', 'Apple A13 Bionic', '4 GB', '64GB', '3969 mAh', 19290000),
(13, 'ip12.jpg', 'Iphone 12', 'AP', 'Apple A14 Bionic', '4 GB', '128 GB', '2815 mAh', 14890000),
(14, 'ip12mn.jpg', 'Iphone 12 Mini', 'AP', 'Apple A14 Bionic', '4 GB', '256 GB', '2227 mAh', 12690000),
(15, 'ip12pro.jpg', 'Iphone 12 Pro', 'AP', 'Apple A14 Bionic', '6 GB', '128 GB', '2815 mAh', 19750000),
(16, 'ip12promax.jpg', 'Iphone 12 Pro Max', 'AP', ' Apple A14 Bionic', '6 GB', '128 GB', '3687 mAh', 24290000),
(17, 'ip13.jpg', 'Iphone 13', 'AP', 'Apple A15 Bionic', '4 GB', '128 GB', '3240 mAh', 17890000),
(18, 'ip13mn.jpg', 'Iphone 13 Mini', 'AP', 'Apple A15 Bionic', '4 GB', '128 GB', '2438 mAh', 17490000),
(19, 'ip13pro.jpg', 'Iphone 13 Pro', 'AP', 'Apple A15 Bionic', '6 GB', '128 GB', '3095 mAh', 26490000),
(20, 'ip13promax.jpg', 'Iphone 13 Pro Max', 'AP', 'Apple A15 Bionic', '6 GB', '128 GB', '4352 mAh', 26290000),
(21, 'ip14.jpg', 'Iphone 14', 'AP', 'Apple A15 Bionic', '6 GB', '128GB', '3279 mAh', 20490000),
(22, 'ip14plus.jpg', 'Iphone 14 Plus', 'AP', 'Apple A15 Bionic', '6 GB', '128GB', '4325 mA', 22690000),
(23, 'ip14pro.jpg', 'Iphone 14 Pro', 'AP', ' Apple A16 Bionic', '6 GB', '256GB', ' 3200 mAh', 25490000),
(24, 'ip14promax.jpg', 'Iphone 14 Pro Max', 'AP', ' Apple A16 Bionic', '6 GB', '256GB', '4323 mAh', 28050000),
(25, 'ipx.jpg', 'Iphone X', 'AP', 'Apple A11 Bionic', '3 GB', '64 GB', '2716 mAh', 6890000),
(26, 'ipxr.jpg', 'Iphone XR', 'AP', 'Apple A12 Bionic', '3 GB', '64 GB', '2942 mAh', 8890000),
(27, 'ipxs.jpg', 'Iphone XS', 'AP', 'Apple A12 Bionic', '4 GB', '64 GB', '2658 mAh', 7750000),
(28, 'ipxsmax.jpg', 'Iphone XS Max', 'AP', 'Apple A12 Bionic', '4 GB', '64 GB', '3174 mAh', 7990000),
(29, 'oppox5.jpg', 'Oppo Find X5 Pro 5G', 'OP', 'Snapdragon 8 Gen 1', '12GB', '256GB', '5000 mAh', 24990000),
(30, 'SSM22.jpg', 'SamSung Galaxy M22', 'SS', 'MediaTek Helio G80', '4 GB', '128 GB', '5000 mAh', 4980000),
(31, 'SSM23.jpg', 'SamSung Galaxy M23 5G', 'SS', 'Snapdragon 750G', '4 GB', '128 GB', '5000 mAh', 5260000),
(32, 'SSM52.jpg', 'SamSung Galaxy M52 5G', 'SS', 'Snapdragon 778G 5G', '6 GB', '128 GB', '5000 mAh', 8260000),
(33, 'SSM53.jpg', 'SamSung Galaxy M53 5G', 'SS', 'MediaTek Dimensity 900 5G', '8GB', '256GB', '5000mAh', 8290000),
(34, 'Xiaomi11T.jpg', 'Xiaomi 11T 5G', 'XI', 'MediaTek Dimensity 1200', '8GB', '128GB', '5000mAh', 10990000),
(35, 'Xiaomi12T.jpg', 'Xiaomi 12T 5G ', 'XI', 'MediaTek Dimensity 8100 Ultra 8 nhân', '8GB', '256GB', '5000mAh', 11190000),
(36, 'Xiaomi13.jpg', 'Xiaomi 13 5G', 'XI', 'Snapdragon 8 Gen 2 8 nhân', '8GB', '256GB', '5000mAh', 18990000),
(37, 'Xiaomi13PRO.jpg', 'Xiaomi 13 Pro 5G', 'XI', 'Snapdragon 8 Gen 2 8 nhân', '12GB', '256GB', '4820mAh', 25990000),
(38, 'PCF4.jpg', 'Xiaomi PoCo F4', 'XI', 'Snapdragon 870', '6GB', '128GB', '4500mAh', 7590000),
(39, 'PCM4PRO5G.jpg', 'Xiaomi PoCo M4 Pro 5G ', 'XI', 'MediaTek Dimensity 810 5G', '4GB', '64GB', '5000mAh', 3790000),
(40, 'PCX4PR5G.jpg', 'Xiaomi PoCo X4 Pro 5G', 'XI', 'Snapdragon 695 5G', '6GB', '128GB', '5000mAh', 4890000),
(41, 'PCX5PRO.jpg', 'Xiaomi PoCo X5 Pro', 'XI', 'Snapdragon 695 5G', '8GB', '128GB', '5000mAh', 5690000),
(42, 'PCX55G.jpg', 'Xiaomi PoCo X5 5G', 'XI', 'Qualcomm SM6375 Snapdragon 695 5G', '6GB', '128GB', '5000mAh', 6690000),
(43, 'RED11.jpg', 'Xiaomi Redmi Note 11', 'XI', 'Snapdragon 680', '6GB', '128GB', '5000mAh', 4390000),
(44, 'RED11PR.jpg', 'Xiaomi Redmi Note 11 Pro', 'XI', 'MediaTek Helio G96', '8GB', '128GB', '5000mAh', 6190000),
(45, 'RED11PR5.jpg', 'Xiaomi Redmi Note 11 Pro 5G', 'XI', 'Snapdragon 695 5G', '8GB', '128GB', '5000mAh', 7890000),
(46, 'RED11S.jpg', 'Xiaomi Redmi Note 11s', 'XI', 'MediaTek Helio G96', '8GB', '128GB', '5000mAh', 5690000),
(47, 'RED12.jpg', 'Xiaomi Redmi 12C ', 'XI', 'MediaTek Helio G85', '4GB', '128GB', '5000mAh', 3590000),
(48, 'RN7.jpg', 'Oppo Reno7', 'OP', 'Snapdragon 680', '8GB', '128GB', '4500mAh', 6390000),
(49, 'RN7PR.jpg', 'Oppo Reno7 Pro 5G', 'OP', 'MediaTek Dimensity 1200 Max', '12GB', '256GB', '4500mAh', 11990000),
(50, 'RN8.jpg', 'Oppo Reno8', 'OP', 'Snapdragon 680', '8GB', '256GB', '4500mAh', 7490000),
(51, 'RN8PR.jpg', 'Oppo Reno8 Pro 5G ', 'OP', 'MediaTek Dimensity 8100 Max 8 nhân', '12GB', '256GB', '4500mAh', 17990000),
(52, 'RN8T.jpg', 'Oppo Reno8 T 5G ', 'OP', 'Snapdragon 695 5G', '8GB', '256GB', '4800mAh', 10990000),
(53, 'S20.jpg', 'SamSung Galaxy S20 FE', 'SS', 'Snapdragon 865', '8GB', '256GB', '4500 mAh', 10530000),
(54, 'S21.jpg', 'SamSung Galaxy S21 FE 5G', 'SS', 'Exynos 2100', '6GB', '128GB', '4500 mAh', 15990000),
(55, 'S22.jpg', 'SamSung Galaxy S22 Ultra 5G', 'SS', 'Snapdragon 8 Gen 1', '12GB', '512GsB', '5000 mAh', 22990000),
(56, 'S23.jpg', 'SamSung Galaxy S23 Ultra 5G', 'SS', 'Snapdragon 8 Gen 2 8 nhân', '12GB', '1TB', '5000 mAh', 33989000),
(57, 'T.jpg', 'Vivo T1x ', 'VV', 'Snapdragon 680', ' 8 GB', '128 GB', '5000 mAh', 5290000),
(58, 'V21.jpg', 'Vivo V21', 'VV', 'MediaTek Dimensity 800U 5G', ' 8 GB', '128 GB', '4000 mAh', 6700000),
(59, 'V23.jpg', 'Vivo V23e', 'VV', 'MediaTek Helio G96', '8 GB', '128 GB', '4050 mAh', 5490000),
(60, 'V235G.jpg', 'Vivo V23 5G', 'VV', 'MediaTek Dimensity 810 5G', '8 GB', '128 GB', '4050 mAh', 9790000),
(61, 'V25.jpg', 'Vivo V25e', 'VV', 'MediaTek Helio G99', '8 GB', '128 GB', '4500 mAh', 7490000),
(62, 'V255G.jpg', 'Vivo V25 5G', 'VV', 'MediaTek Dimensity 900 5G', '8 GB', '128 GB', '4500 mAh', 9490000),
(63, 'Y02.jpg', 'Vivo Y02 ', 'VV', 'MediaTek MT6762 (Helio P22)', '2 GB', '32GB', '5000 mAh', 2790000),
(64, 'Y21.jpg', 'Vivo Y21s', 'VV', 'MediaTek Helio G80', '6 GB', '128 GB', '5000 mAh', 4490000),
(65, 'Y22.jpg', 'Vivo Y22s', 'VV', '', '6 GB', '128 GB', '5000 mAh', 5290000),
(66, 'Y33.jpg', 'Vivo Y33s', 'VV', 'MediaTek Helio G80', '8 GB', '128 GB', '5000 mAh', 5140000),
(67, 'Y55.jpg', 'Vivo Y55 ', 'VV', 'Snapdragon 680', '8 GB', '128 GB', '5000 mAh', 5340000),
(68, 'ZF35G.jpg', 'SamSung Galaxy Z Flip3 5G', 'SS', 'Snapdragon 888', '8 GB', '128 GB', '3300 mAh', 12550000),
(69, 'ZF4.jpg', 'SamSung Galaxy Z Flip4', 'SS', 'Snapdragon 8+ Gen 1', '8 GB', '128 GB', '3700 mAh', 19989000),
(70, 'ZF4BE.jpg', 'SamSung Z Flip4 Bespoke ', 'SS', 'Snapdragon 888', '8 GB', '128 GB', '3300 mAh', 21989000),
(71, 'ZF04.jpg', 'SamSung Galaxy Z Fold 4', 'SS', 'Snapdragon 8+ Gen 1', '12 GB', '256 GB', '4700 mAh', 37990000);

-- --------------------------------------------------------

--
-- Table structure for table `donggop`
--

DROP TABLE IF EXISTS `donggop`;
CREATE TABLE IF NOT EXISTS `donggop` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `HoTen` varchar(50) COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `SDT` varchar(20) COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Email` varchar(100) COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `DongGop` text COLLATE utf8mb4_vietnamese_ci,
  `NgayDG` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `donggop`
--

INSERT INTO `donggop` (`ID`, `HoTen`, `SDT`, `Email`, `DongGop`, `NgayDG`) VALUES
(2, 'Mạnh Tài', '0768643465', 'MTai@gmail.com', 'Mong bán thêm nhiều sản phẩm hơn.', '10/04/2023 15:15:30'),
(3, 'Nguyễn Văn Tèo', '02389479237', 'Teo@gmail.com', 'Mong có thể làm web với nhiều chức năng hơn.', '12/04/2023 21:19:52'),
(4, 'Nguyễn Văn A', '0584488859', 'A@gmail.com', 'Mong thêm nhiều sản phẩm hơn.', '12/04/2023 21:20:47'),
(5, 'Thành Trung', '0900318273', 'Trung@gmail.com', 'Chăm sóc khách hàng chưa tốt.', '12/04/2023 21:22:21');

-- --------------------------------------------------------

--
-- Table structure for table `donhang`
--

DROP TABLE IF EXISTS `donhang`;
CREATE TABLE IF NOT EXISTS `donhang` (
  `MaDH` int NOT NULL AUTO_INCREMENT,
  `HoTen` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `SDT` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `DiaChi` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `GhiChu` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci,
  `NgayMua` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `TongTien` double DEFAULT NULL,
  PRIMARY KEY (`MaDH`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `donhang`
--

INSERT INTO `donhang` (`MaDH`, `HoTen`, `SDT`, `Email`, `DiaChi`, `GhiChu`, `NgayMua`, `TongTien`) VALUES
(38, 'Đinh Thành Tín', '0366050211', 'tin5@gmail.com', '111 Hoàng Văn Thụ', '', '07/04/2023 13:36:18', 19989000),
(43, 'Đặng Ngọc Huy', '0584488859', 'huy123@gmail.com', '122 Hoàng Văn Thụ', 'Chỉ được giao vào ngày thứ 2.', '09/04/2023 19:49:13', 43130000),
(44, 'Minh Huy', '0366050208', 'HHuy@gmail.com', '10 Thành Công', '', '09/04/2023 19:55:13', 11380000);

-- --------------------------------------------------------

--
-- Table structure for table `hang_dt`
--

DROP TABLE IF EXISTS `hang_dt`;
CREATE TABLE IF NOT EXISTS `hang_dt` (
  `MaHang` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `TenHang` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `image` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  PRIMARY KEY (`MaHang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `hang_dt`
--

INSERT INTO `hang_dt` (`MaHang`, `TenHang`, `image`) VALUES
('AP', 'APPLE', 'apple.png'),
('OP', 'OPPO', 'oppo.png'),
('SS', 'SAMSUNG', 'samsung.png'),
('VV', 'VIVO', 'vivo.png'),
('XI', 'XIAOMI', 'xiaomi.png');

-- --------------------------------------------------------

--
-- Table structure for table `tintuc`
--

DROP TABLE IF EXISTS `tintuc`;
CREATE TABLE IF NOT EXISTS `tintuc` (
  `ID` int NOT NULL AUTO_INCREMENT,
  `Image` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `TieuDe` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci DEFAULT NULL,
  `Noidung` text CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `tintuc`
--

INSERT INTO `tintuc` (`ID`, `Image`, `TieuDe`, `Noidung`) VALUES
(1, 'tintuc1.jpg', 'Dòng sản phẩm iPhone 15 của Apple', '<p>Dòng sản phẩm iPhone 15 của Apple\r\nDòng iPhone mới của Apple thường ra mắt vào tháng 9 và chúng ta không có lý do gì để tin rằng năm 2023 sẽ khác đi. Việc áp dụng sạc USB-C là một trong những thay đổi lớn nhất mà nhiều người mong đợi sẽ thấy trên iPhone thế hệ tiếp theo của Apple. Liên minh Châu Âu gần đây đã yêu cầu tất cả các điện thoại mới được bán trong khu vực phải hỗ trợ sạc USB-C vào năm 2024. </p>\r\n\r\n<p>Apple cho biết họ sẽ tuân thủ các quy tắc này, nhưng không nói rõ liệu điều đó có nghĩa là chúng ta sẽ thấy sự chuyển đổi sang USB-C bắt đầu từ năm 2024 hay không. Công ty cũng chưa xác nhận liệu iPhone USB-C có được phát hành toàn cầu hay không hay nó sẽ chỉ là một kiểu máy ở châu Âu.Mặt khác, chúng ta có thể thấy những thay đổi thường lệ như một số nâng cấp về máy ảnh và bộ xử lý mới. Nhà phân tích Ming-Chi Kuo của TF International Securities, người nổi tiếng với việc đưa ra dự đoán về các sản phẩm sắp ra mắt của Apple, cũng cho biết Apple có thể làm nhiều hơn để phân biệt iPhone 15 Pro với iPhone 15 thông thường.</p>\r\n<p>\r\nNó đã thực hiện một bước theo hướng đó với thế hệ iPhone 14 bằng cách giữ các tính năng như Dynamic Island và bộ xử lý A16 Bionic mới dành riêng cho dòng Pro. Tuy nhiên, điều thú vị hơn là ý tưởng rằng Apple có thể phân biệt rõ hơn iPhone 15 Pro Max lớn hơn với iPhone 15 Pro nhỏ hơn, theo Kuo. Sự khác biệt chính giữa Pro thông thường và Pro Max nằm ở kích thước màn hình. Cung cấp cho Pro Max một số đặc quyền bổ sung có thể thuyết phục người mua sắm vung tiền hơn cho chiếc iPhone lớn nhất (và đắt nhất) của Apple. Mark Gurman của Bloomberg cũng tin rằng Apple có thể đổi tên iPhone Pro Max thành iPhone Ultra trong tương lai để phù hợp hơn với các sản phẩm khác như Apple Watch Ultra. Quá trình chuyển đổi được mong đợi từ lâu của iPhone sang USB-C được cho là lý do lớn nhất để hào hứng với điện thoại thông minh tiếp theo của Apple. Việc chuyển đổi có nghĩa là người dùng iPhone cuối cùng sẽ có thể sạc iPhone, iPad và Mac của họ bằng cùng một loại cáp sạc, giảm ma sát và giúp iPhone thuận tiện hơn nhiều. \r\n</p>\r\nChúng ta cũng đang mong chờ xem liệu Apple có phân biệt rõ hơn iPhone 15 Pro Max với iPhone 15 Pro hay không. Apple cần cung cấp cho những chiếc iPhone siêu lớn của mình nhiều chức năng hơn để tận dụng màn hình lớn hơn của chúng, tương tự như iPad'),
(2, 'tintuc2.jpg', 'Xiaomi lại dậy sóng với bộ đôi điện thoại giá rẻ mới', '<p>Thương hiệu phụ của Xiaomi đã lặng lẽ bổ sung hai mẫu Redmi A2 và Redmi A2+ giá rẻ trên trang web toàn cầu của Mi. Việc lặng lẽ ra mắt có thể bắt nguồn từ việc bộ đôi sản phẩm này hướng đến phân khúc cấp thấp hơn nhiều so với các mẫu ra mắt trước đó, tuy nhiên không phải vì vậy mà chúng bị xem thường.</p>\r\n<p>Redmi A2 là chiếc điện thoại có màn hình cảm ứng 6,52 inch độ phân giải 720 x 1600 pixel, đi kèm chip xử lý MediaTek Helio G36 kết hợp RAM 2 GB hoặc 3 GB, cùng bộ nhớ trong 32 GB có thể mở rộng, camera sau 8 MP với ống kính phụ QVGA cùng camera 5 MP ở mặt trước cho khả năng chụp ảnh tự suống. Pin dung lượng 5.000 mAh hỗ trợ sạc 10W. Bộ sạc 10W đi kèm trong hộp và quá trình sạc được thực hiện qua microUSB.</p>\r\n<p>Redmi A2+ dường như không có sự khác biệt so với Redmi A2, với điểm duy nhất được bổ sung là cảm biến vân tay ở phía sau. Sẽ không bất ngờ khi chúng đều được bán với giá rẻ khi được phát hành ra thị trường trong tương lai không xa. Người dùng có thể lựa chọn Redmi A2 và A2+ với các màu Xanh lam nhạt, Xanh lục nhạt và Đen.</p>'),
(3, 'tintuc3.jpg', 'Samsung lặng lẽ ra mắt Galaxy M54 giá cực chất', '<p>Galaxy M54 là mẫu smartphone đi kèm màn hình cảm ứng Super AMOLED 6,7 inch độ phân giải 1080 x 1200 pixel, tần số 120 Hz, chip Exynos 1380 kết hợp RAM 8 GB và bộ nhớ trong 128 GB hoặc 256 GB có thể mở rộng.</p>\r\n<p>Ở mặt sau máy đi kèm camera chính 108 MP với tính năng OIS, kết hợp camera góc siêu rộng 8 MP, camera macro 2 MP, camera selfie 32 MP và pin 6.000 mAh hỗ trợ sạc có dây 25W.</p>\r\n<p>Điện thoại chạy Android 13 với giao diện người dùng One UI 5.1. Máy có kính cường lực Gorilla Glass 5 ở mặt trước và nhựa ở những nơi khác. Người dùng được cung cấp các lựa chọn màu Xanh đậm và Bạc.</p>\r\n<p>So với Galaxy A54, Galaxy M54 có màn hình lớn hơn (6,7 inch so với 6,4 inch), camera chính độ phân giải cao hơn (108 MP so với 50 MP), camera macro độ phân giải thấp hơn (2 MP so với 5 MP) và pin lớn hơn 20% (6.000 mAh so với 5.000 mAh).</p>'),
(4, 'tintuc4.jpg', 'Nâng cấp đáng chú ý trên Redmi Note 12', '<p>Redmi Note 12 thiết kế lại cụm camera sau, vẻ ngoài mỏng gọn hơn, tăng kích thước màn hình và chipset Snapdragon 680 cho hiệu năng mạnh mẽ. Xiaomi chọn 23/3 là ngày ra mắt Redmi Note 12 Series trên thị trường toàn cầu. Tại Việt Nam, model này sẽ được giới thiệu vào cuối tháng ba với giá 6 triệu đồng cùng nhiều quà tặng. Redmi Note 12 là phiên bản kế nhiệm của Redmi Note 11 đã ra mắt vào đầu năm nay.</p>\r\n<p>Thiết kế tinh tế hơn</p>\r\n\r\n<p>So với thế hệ trước, Redmi Note 12 bố trí cụm camera sau gọn gàng và đẹp mắt hơn. Điện thoại chỉ có hai ống kính được sắp xếp theo chiều dọc bên trong mô-đun máy ảnh hình chữ nhật. Thiết kế mới trông tinh tế và cân xứng hơn so với hệ thống bốn camera trông khá rối của Redmi Note 11.</p>\r\n</p>Về kích thước, Redmi Note 12 có thân máy mỏng 8 mm, trong khi Redmi Note 11 dày hơn một chút là 8,1 mm. Tuy nhiên, model mới có trọng lượng lên tới 188 gram, trong khi thế hệ trước nặng chỉ 179 gram.</p>\r\n\r\n<p>Ở mặt trước, cả hai điện thoại này đều sử dụng thiết kế đục lỗ để chứa camera selfie. Viền bezel hai cạnh bên cũng như cạnh trên khá mỏng, phần cằm dày hơn đôi chút.</p>\r\n\r\n<p>Nâng cấp màn hình</p>\r\n\r\n<p>Màn hình là một trong những khía cạnh mà Redmi Note 12 chú trọng nâng cấp. Model mới đi kèm tấm nền AMOLED 6,67 inch có độ phân giải 2.400 x 1.080 pixel, tốc độ làm mới 120 Hz và độ sáng tối đa 1.200 nits, tối ưu trải nghiệm thị giác. Mẫu tiền nhiệm có kích thước nhỏ hơn (6,43 inch), tốc độ làm mới dừng ở mức 90 Hz.</p>\r\n<p>Hiệu năng mạnh mẽ</p>\r\n\r\n<p>Thế hệ mới trang bị bộ xử lý Snapdragon 680, sản xuất trên tiến trình 6 nm tiên tiến và có 8 nhân xử lý. Sản phẩm xử lý tốt hầu hết tác vụ hàng ngày, kể cả khi chơi những tựa game có mức đồ họa trung bình.</p>\r\n\r\n<p>Về bộ nhớ, phiên bản cao cấp nhất của Redmi Note 12 có RAM 8 GB và bộ nhớ trong 256 GB, trong khi Redmi Note 11 4G chỉ có 4 GB RAM và 128 GB bộ nhớ trong. Không gian lưu trữ lớn mang đến trải nghiệm đa nhiệm mượt hơn, đáp ứng nhu cầu chụp ảnh, quay phim, tải ứng dụng. cũng như không gian lưu trữ thoải mái hơn khi sử dụng Redmi Note 12.</p>\r\n\r\n<p>Máy chạy hệ điều hành Android 12 với giao diện người dùng MIUI 13. Phần mềm trên thế hệ trước là Android 11, cũ hơn với MIUI 12.5.</p>'),
(5, 'tintuc5.jpg', 'Lý do smartphone Xiaomi không có mặt tại Mỹ', '<p>Xiaomi hiện là hãng smartphone đứng thứ ba thế giới nhưng không có sản phẩm nào được bán chính thức tại Mỹ, chủ yếu do mô hình kinh doanh. Theo thống kê quý IV/2022 của Counterpoint Research, Apple vươn lên dẫn đầu thị phần smartphone toàn cầu với 23%, đẩy Samsung xuống thứ hai với 19%. Xếp thứ ba là Xiaomi từ Trung Quốc.</p>\r\n<p>Theo thống kê quý IV/2022 của Counterpoint Research, Apple vươn lên dẫn đầu thị phần smartphone toàn cầu với 23%, đẩy Samsung xuống thứ hai với 19%. Xếp thứ ba là Xiaomi từ Trung Quốc.</p>\r\n<p>\r\nMỹ là một trong những thị trường smartphone lớn nhất thế giới. Năm 2011, chỉ 35% người Mỹ sở hữu điện thoại thông minh, nhưng 10 năm sau con số đã lên 85%. Tuy vậy, danh sách sản phẩm gần như không có mặt của Xiaomi.</p>\r\n<p>\r\nXiaomi sản xuất nhiều đồ điện tử và gia dụng, từ xe tay ga điện, đồng hồ và tai nghe nhét tai cho đến hộp giải mã tín hiệu, máy cạo râu, máy hút bụi, nồi cơm điện. Trong đó, smartphone của hãng được đánh giá là có chất lượng hoàn thiện tốt cùng mức giá rẻ và hiện có mặt ở hơn 50 quốc gia.\r\n</p>\r\n<p>\r\nTừng xuất hiện chóng vánh tại Mỹ\r\n</p>\r\n<p>\r\nTháng 2/2016, US Mobile, nhà khai thác mạng di động ảo (MVNO) trên hạ tầng viễn thông của T-Mobile, thông báo bán một số mẫu điện thoại của Xiaomi và Meizu. Trang chủ nhà mạng cũng đăng các model mới, trong đó có Mi Mix với màn hình tràn ba cạnh.\r\n</p>\r\n<p>\r\nNhưng sau chưa đến 24 tiếng, T-Mobile dừng bán với lý do điện thoại Xiaomi cần trải qua \"thủ tục chứng nhận bổ sung\". Sau đó, đại diện Xiaomi ra thông báo họ chưa cho phép US Mobile bán hàng, hành động của nhà mạng này là tự phát. Công ty cũng khẳng định chưa có kế hoạch với các nhà phân phối ủy quyền về việc bán điện thoại của họ trong tương lai.</p>\r\n<p>\r\nSau đó, smartphone Xiaomi chỉ còn được bán qua đường xách tay hoặc qua các trang thương mại điện tử như Amazon, eBay. Tuy nhiên, tại Mỹ, hãng vẫn bán chính hãng nhiều sản phẩm thuộc hệ sinh thái smarthome, thiết bị đeo, đồ gia dụng.\r\n</p>\r\n<p>\r\nTháng 1/2021, trong những ngày cuối nhiệm kỳ tổng thống Mỹ của ông Donald Trump, Xiaomi bị đưa vào danh sách đen với lý do là \"công ty quân sự Trung Quốc\". Động thái này được cho là đã \"bít cửa\" Xiaomi ở mảng smartphone tại nước này, dù sau đó họ đã được đưa ra khỏi danh sách cấm.\r\n</p>\r\n<p>\r\nNhững lý do chính\r\n</p>\r\n<p>\r\nTheo các chuyên gia, có nhiều nguyên nhân khiến Xiaomi kém mặn mà với thị trường Mỹ dù nước này có tỷ lệ sử dụng smartphone hàng đầu thế giới. Trong đó, lý do chính liên quan đến mô hình kinh doanh.\r\n</p>\r\n<p>\r\nXiaomi hiện cam kết chỉ thu 5% lợi nhuận từ việc bán thiết bị di động, trong đó có smartphone. Số tiền cao hơn sẽ dùng vào các mục đích nghiên cứu, tăng tính năng và giảm giá sản phẩm. Chiến lược này hiện phát huy hiệu quả ở nhiều nơi, như Trung Quốc, châu Á, châu Phi và một số nước châu Âu.</p>\r\n\r\n\r\n\r\n'),
(6, 'tintuc6.jpg', 'Loạt cải tiến nhằm \'dẫn đầu xu hướng\' trên Galaxy S', '<p>Thế hệ flagship Samsung liên tục nâng cấp cấu hình, thiết kế nhằm phổ thông trải nghiệm nhiếp ảnh nghệ thuật, mở ra xu hướng chụp đêm, thao tác đa nhiệm... Samsung vừa ấn định ngày ra mắt bộ ba dòng S mới nhất vào 2/2. Trước thềm sự kiện Galaxy Unpacked thường niên, nhiều tín đồ công nghệ thống kê lại những cải tiến qua hàng năm của series này để đưa ra dự đoán về mẫu Galaxy mới.</p>\r\n\r\n<p>\r\nBằng nhiều tính năng thông minh, Galaxy S21 series giúp đơn giản hóa trải nghiệm nhiếp ảnh để người dùng dễ dàng lưu giữ lại khoảnh khắc đẹp và có cái nhìn đa chiều như một nghệ sĩ thực thụ.\r\n</p>\r\n<p>\r\nNổi bật nhất là Galaxy S21 Ultra với 4 camera bao gồm camera chính độ phân giải 108 megapixel, góc rộng 12 megapixel và hai camera dành riêng cho việc zoom 3x, 10x. Kèm theo là cảm biến lấy nét bằng laser. Khả năng xử lý mạnh mẽ cho phép chiếc máy này zoom kết hợp (hybrid) lên tới 100x, quay phim 8K và slo-mo 960fps. Kết hợp với nâng cấp mạnh mẽ từ phần mềm đem lại cảm giác lấy nét nhanh gọn, không bỏ lỡ các khoảnh khắc.</p>\r\n\r\nTrang Tom\'s Guide nhận xét: \"Galaxy S21 Ultra có tất cả yếu tố tạo nên chiếc điện thoại Android tốt nhất\".'),
(7, 'tintuc7.jpg', 'Hot: Apple chính thức công bố ngày tổ chức sự kiện WWDC 2023', '<p>Apple hôm nay đã thông báo rằng, Hội nghị các nhà phát triển toàn cầu thường niên lần thứ 34 sẽ diễn ra từ thứ hai, ngày 5/6 đến thứ sáu, ngày 9/6.</p>\r\n\r\n<p>Giống như WWDC 2020, 2021 và 2022, WWDC 2023 sẽ là một sự kiện trực tuyến trong phần lớn thời gian và sẽ mở cửa miễn phí cho tất cả các nhà phát triển.\r\nApple sẽ cung cấp các phiên và phòng thí nghiệm trực tuyến, cho phép các nhà phát triển tìm hiểu về các tính năng và phần mềm mới sẽ được công bố tại WWDC. Cũng sẽ có cuộc thi Swift Student Challenge truyền thống, với việc Apple chấp nhận đơn đăng ký cho đến ngày 19 tháng 4.</p>\r\n\r\n<p>Mặc dù ‌WWDC 2023‌ một lần nữa sẽ được tổ chức trực tuyến, nhưng Apple đang lên kế hoạch cho một sự kiện đặc biệt kéo dài cả ngày dành cho các nhà phát triển và sinh viên được chọn, sẽ diễn ra vào ngày 5/6 tại khuôn viên Apple Park. Những người tham dự sẽ có thể xem bài phát biểu quan trọng và video State of the Union, gặp gỡ một số nhân viên của Apple và tham gia giải thưởng Apple Design Awards. Được biết, “Nhà Táo” đã tổ chức một sự kiện trực tiếp tương tự vào năm ngoái.\r\n</p>\r\n<p>\r\nCác thành viên thuộc chương trình Nhà phát triển Apple hiện tại, cựu sinh viên Apple Entrepreneur Camp, những người chiến thắng Swift Student Challenge trước đây và các thành viên Chương trình Doanh nghiệp Nhà phát triển Apple hiện tại có thể gửi yêu cầu tham dự sự kiện ‌Apple Park‌. “Táo khuyết” có kế hoạch chọn người tham dự bằng xổ số ngẫu nhiên, với các thông báo được đặt trước ngày 5 tháng 4 lúc 6:00 chiều.</p>\r\n\r\n<p>Apple sẽ tổ chức một sự kiện quan trọng vào thứ hai, ngày 5 tháng 6 để giới thiệu iOS 17 , iPadOS 17, tvOS 17, watchOS 10, macOS 14 và nhiều khả năng một số sản phẩm phần cứng cũng góp mặt. Sự kiện năm nay dự kiến ​​sẽ tập trung vào kính thực tế ảo hỗn hợp AR/VR mà Apple đang phát triển và chúng ta cũng có thể thấy Mac Pro mới cũng như MacBook Air 15 inch.</p>'),
(8, 'tintuc8.jpg', 'Apple từ chối mức tăng giá sản xuất chip A17 Bionic và Apple M3 của TSMC.', '<p>Theo một blogger, Apple đã từ chối yêu cầu tăng giá của TSMC vào năm 2023. Quyết định này được đưa ra do doanh số bán iPhone đang sụt giảm khiến “Nhà Táo” không đồng ý mức tăng giá mới của nhà sản xuất chip vì công nghệ mới.</p>\r\n\r\n<p>Apple cho rằng họ đã trả tiền cho quy trình mới và bất kỳ việc tăng giá nào nữa sẽ là không công bằng do iPhone có doanh số bán hàng ảm đạm hơn so với các năm trước.\r\n</p>\r\n<p>\r\nNhững khó khăn của TSMC trong việc sản xuất chip 3nm cũng khiến “Táo khuyết” phải xem xét lại các mục tiêu hiệu suất cho SoC trên các mẫu iPhone cao cấp sắp tới. Là khách hàng duy nhất cho chip 3nm của TSMC, Apple đang chờ gã khổng lồ sản xuất chất bán dẫn đưa ra giải pháp. Tình hình hiện tại có thể gây nguy hiểm cho mối quan hệ hợp tác lâu dài giữa hai công ty, bởi Apple có thể phải hy sinh hiệu năng của chip A17 nếu TSMC không có giải pháp phù hợp.</p>\r\n\r\n<p>Những lo ngại về hiệu suất cũng có thể lan rộng ra chip Silicon M3 dành cho máy Mac và iPad thế hệ tiếp theo. Nếu quy trình 3nm của TSMC không thể đáp ứng được kỳ vọng của Apple, hiệu suất bộ xử lý M3 cũng sẽ bị giảm hiệu suất.</p>\r\n\r\n<p>Những người trong ngành suy đoán rằng, “Nhà Táo” có thể chọn tập trung cải tiến năng lượng thay vì hiệu suất thô trên các SoC 3nm đầu tiên của mình. Đây sẽ là một sự thay đổi chiến lược để đối phó với những thách thức đang diễn ra với quy trình 3nm của TSMC. Cùng chờ xem nhé!</P>'),
(9, 'tintuc9.jpg', 'Realme 11 Pro 5G và Realme 11 Pro+ 5G lộ thiết kế trên chứng nhận TENAA, sẽ sớm ra mắt', '<p>Realme dường như đang có kế hoạch ra mắt các điện thoại mới thuộc dòng Realme 11 Pro 5G của họ trong thời gian tới.</p>\r\n\r\n<p>Theo đó, hai điện thoại Realme 11 Pro 5G và Realme 11 Pro+ 5G mới đây vừa được phát hiện trên cơ quan chứng nhận TENAA. Nhờ đó mà chúng ta có được những thông tin thú vị về thiết kế của bộ đôi này.</p>\r\n\r\n<p>Như bạn có thể thấy, các điện thoại Realme 11 Pro 5G sắp tới sẽ sử dụng thiết kế đục lỗ để chứa camera selfie nằm ở vị trí chính thức viền trên. Các hình ảnh cũng xác nhận nút nguồn và âm lượng sẽ được đặt ở cạnh phải của điện thoại.</p>\r\n\r\n<p>Ở mặt sau, Realme 11 Pro 5G và Realme 11 Pro+ 5G sẽ có thân máy bo cong nhẹ về hai cạnh nhằm mang đến cảm giác cầm nắm thoải mái hơn cho người dùng. Bộ đôi này có mô-đun máy ảnh hình tròn khá lớn nằm ở vị trung tâm của nửa trên mặt sau. Thiết kế mô-đun máy ảnh tương tự như một số điện thoại thông minh cao cấp của Huawei và Honor đã ra mắt tại Trung Quốc.</p>\r\n\r\n<p>Các hình ảnh tiết lộ rằng điện thoại dòng Realme 11 Pro có thiết lập ba camera ở mặt sau. Ngoài ra còn có một mô-đun đèn flash LED ở trên cùng để hỗ trợ chụp ảnh thiếu sáng. Chúng ta cũng có thể thấy logo Realme ở dưới.</p>\r\n\r\n<p>Đáng tiếc là hiện chúng ta chưa có bất kỳ thông tin gì về cấu hình của hai điện thoại thông minh này.</p>'),
(10, 'tintuc10.jpg', 'Vivo Y11 4G ra mắt với màn hình IPS LCD, pin chờ lên tới 28 ngày', '<p>Vivo mới đây vừa âm thầm ra mắt một chiếc smartphone giá rẻ mới, có tên gọi là Vivo Y11 4G. Điện thoại này có khung viền phẳng, mặt lưng nhựa và sở hữu cấu hình phần cứng khá tốt.</P>\r\n\r\n<p>Bắt đầu từ mặt trước, Vivo Y11 4G được trang bị màn hình giọt nước bắt mắt để chứa camera selfie 5MP với viền bezel các cạnh vẫn còn khá dày. Smartphone này có 2 tùy chọn màu sắc để người dùng lựa chọn là obsidian black và ice blue. Nó có thân máy làm từ chất liệu nhựa polycarbonate, mô-đun máy ảnh hình tròn được bao quanh bởi cụm hình chữ nhật. Điện thoại chỉ có camera 8MP duy nhất ở mặt sau với sự hỗ trợ của đèn flash LED.</p>\r\n\r\n\r\n\r\n<p>Về cấu hình, Vivo Y11 4G có màn hình IPS LCD 6.51 inch, độ phân giải HD+ (1,600 x 720 pixel). Màn hình này có hỗ trợ tốc độ làm mới 60Hz tiêu chuẩn. Bên trong, smartphone này sử dụng chipset 8 nhân của MediaTek (chưa rõ model), có RAM lên tới 6GB và bộ nhớ trong 64GB, có thể mở rộng thêm thông qua khe cắm thẻ nhớ microSD.</p>\r\n\r\n</p>Vivo Y11 4G có pin 5,000mAh với hỗ trợ sạc 10W qua cổng micro-USB. Mức dung lượng này khá tốt nên có thể đáp ứng một ngày dài sử dụng với cường độ cao của người dùng. Vivo cho biết mẫu di động giá rẻ mới ra mắt của họ có thời gian chờ lên tới 28 ngày chỉ với một lần sạc. Máy có độ dày 8.49mm.</p>'),
(11, 'tintuc11.jpg', 'Realme GT Neo 5 SE sẽ có lựa chọn cấu hình 16GB RAM + 1TB bộ nhớ trong', '<p>Sau khi tiết lộ thời lượng sử dụng của Realme GT Neo 5 SE, nhà sản xuất cũng đã công bố lựa chọn cấu hình ấn tượng của chiếc máy.</P>\r\n\r\n<p>Realme GT Neo 5 SE sẽ có lựa chọn cấu hình lên tới 16GB RAM + 1TB bộ nhớ trong.\r\n</p>\r\n<p>Theo bài đăng chính thức của Realme trên Weibo, Realme GT Neo 5 SE sẽ có tới 16GB RAM LPDDR5X, cùng 1TB bộ nhớ trong UFS 3.1. Kết hợp với bộ vi xử lý Snapdragon 7+ Gen 2, thiết bị sắp ra mắt hứa hẹn đem đến hiệu năng cao.</p>\r\n\r\n<p>Realme GT Neo 5 SE dự kiến sẽ được trang bị một viên pin 5500mAh, hứa hẹn thời gian sử dụng máy có thể kéo dài tới 48 giờ trong một lần sạc. Hơn thế nữa, máy còn hỗ trợ sạc nhanh 100W, có thể sạc đầy thiết bị trong chưa tới 40 phút.</p>\r\n\r\n<p>Màn hình của Realme GT Neo 5 SE cũng không hề kém cạnh khi nhà sản xuất đã hé lộ rằng thiết bị này sẽ có màn hình OLED với viền mỏng. Tấm nền có độ phân giải 1.5K, tần số quét 144Hz và PWM dimming 2160Hz.</p>\r\n\r\n<p>Realme sẽ ra mắt Realme GT Neo 5 SE, sản phẩm rất đáng mong đợi của hãng, tại Trung Quốc vào ngày 3/4.</p>'),
(12, 'tintuc12.jpg', 'Galaxy S23 FE sẽ ra mắt vào cuối năm nay với một bất ngờ', '<p>Đã có rất nhiều tin đồn trái chiều về Galaxy S23 FE trong những tháng gần đây, chủ yếu xoay quanh khung thời gian ra mắt của smartphone này.</p>\r\n\r\n<p>Hôm nay, nguồn tin đến từ Sammobiles vừa độc quyền chia sẻ rằng Samsung thực sự có kế hoạch ra mắt chiếc S23 FE vào quý 4 năm nay với một số bất ngờ.</p>\r\n\r\n<p>Được biết, dòng Galaxy S23 ra mắt vào đầu năm nay với bộ xử lý Snapdragon 8 Gen 2 for Galaxy độc quyền đến từ Qualcomm. Tuy nhiên, với dòng Fan Edition thì Samsung dường như sẽ trang bị chip Exynos 2200 cho Galaxy S23 FE sắp ra mắt ở tất cả các thị trường.</p>\r\n\r\n<p>Nếu bạn không nhớ thì chip Exynos 2200 được sử dụng bên trong dòng Galaxy S22 ở châu Âu, và đây là bộ xử lý đầu tiên của Samsung có GPU AMD. Exynos 2200 sẽ được gần hai năm tuổi vào thời điểm Galaxy S23 FE ra mắt, vì vậy hy vọng nó vẫn được lòng người dùng.</p>\r\n\r\n<p>Ngoài ra, Galaxy S23 FE còn được kỳ vọng sở hữu camera chính có độ phân giải 50MP, đi kèm các mức dung lượng lưu trữ 128GB/256GB cùng dung lượng RAM 8GB. Điện thoại này cũng được kỳ vọng có pin 4,500 mAh như thế hệ trước với hỗ trợ sạc nhanh 25W. Cùng chờ xem nhé!</p>'),
(13, 'tintuc13.jpg', 'OPPO Find N2 Flip đạt chứng nhận TUV Rheinland, bền bỉ với hơn 400K lần gập', '<p>OPPO Find N2 Flip là siêu phẩm màn hình gập vừa cập bến thị trường Việt Nam, mang đến cho người dùng trải nghiệm mới mẻ và liền mạch. </p>\r\n\r\n<p>Giống như Galaxy Z Flip4 của Samsung, điện thoại này sở hữu cơ chế gập dọc dạng vỏ sò, giúp thu nhỏ điện thoại theo chiều dọc tương tự như một chiếc gương cầm tay rất gọn nhẹ. Bên cạnh đó, Find N2 Flip còn được gia công tỉ mỉ, không để lộ nếp gấp giữa hai màn hình, giúp hạn chế bụi bẩn và dị vật rơi vào. Nếu bạn thắc mắc rằng mẫu điện thoại này có thể gập mở bao nhiêu lần thì OPPO sẽ giải đáp cho bạn.</p>\r\n\r\n<p>Cụ thể, OPPO cho biết Find N2 Flip đã đạt chứng nhận TUV Rheinland nên vẫn hoạt động tốt sau 400,000 chu kỳ gập và mở thiết bị. Điều đó có nghĩa là bạn có thể mở và đóng điện thoại khoảng 100 lần một ngày trong hơn 10 năm. Hơn nữa, điện thoại thông minh này thậm chí đã được thử nghiệm để chịu được 100,000 lần gập ở nhiệt độ thấp tới -20ºC và cao tới 50ºC. Những con số ấn tượng này đủ để người dùng thoải mái gập mở mà không lắng lo về độ bền.</p>\r\n\r\n<p>Chưa hết, thiết kế gập dọc của OPPO Find N2 Flip còn mang tới khả năng “biến hình” thú vị để phục vụ cho các nhu cầu sử dụng khác nhau của người dùng. Kết hợp với màn hình phụ có kích thước lớn lên đến 3.26 inch cùng nhiều tính năng hữu ích, bạn sẽ có được những trải nghiệm vô cùng khác biệt.</p>\r\n\r\n<p>Ngoài ra, OPPO Find N2 Flip còn mang trong mình sức mạnh không hề thua kém bất kỳ sản phẩm nào khác trên thị trường với vi xử lý Mediatek Dimensity 9000+ cùng dung lượng RAM 8GB và dung lượng bộ nhớ trong 256GB. Đồng thời, cảm biến Sony IMX890 với độ phân giải 50MP cũng được trang bị giúp nâng tầm trải nghiệm chụp ảnh trên điện thoại màn hình gập.</p>'),
(14, 'tintuc14.jpg', 'Độ nhạy nút trạng thái rắn của iPhone 15 Pro có thể được tùy chỉnh để sử dụng với ốp lưng và găng ta', '<p>Theo rò rỉ mới đền từ diễn đàn Macrumors, người dùng iPhone 15 Pro và iPhone 15 Pro Max sẽ có thể tùy chỉnh độ nhạy của các nút ở trạng thái rắn trên thiết bị của họ nhờ một công tắc chuyển đổi độ nhạy mới trong ứng dụng Cài đặt.</p>\r\n\r\n<p>Đầu tuần này, một thành viên khác của diễn đàn cũng từng tiết lộ thông tin cho biết các mẫu iPhone 15 Pro sẽ sử dụng chip năng lượng cực thấp mới cho phép các nút âm lượng, nguồn và nút “Action” mới vẫn hoạt động khi điện thoại hết pin hoặc tắt nguồn.</p>\r\n\r\n<p>Một số người dùng iPhone ngay lập tức bày tỏ lo ngại về cách các nút điện dung mới sẽ hoạt động khi họ sử dụng ốp lưng hoặc đeo găng tay. Giải đáp thắc mắc này, rò rỉ hôm nay tiết lộ rằng iOS 17 sẽ mang tới một nút chuyển đổi mới trong ứng dụng Cài đặt, cho phép người dùng tùy chỉnh độ nhạy của các nút để phù hợp với các tình huống sử dụng khác nhau này.</p>\r\n\r\n<p>Được biết, các nhà sản xuất ốp lưng iPhone thường nhận được các chi tiết thiết kế về các model sắp ra mắt. Do đó, chúng ta nhiều khả năng sẽ sớm được kiểm chứng thông tin ngày hôm nay thông qua các hình ảnh ốp lưng dòng iPhone 15 bị rò rỉ trong thời gian tới.</p>\r\n\r\n<p>Theo các tin đồn trước đây, các nút trạng thái rắn mới dự kiến ​​sẽ chỉ dành riêng cho các mẫu iPhone 15 Pro, trong khi các mẫu iPhone 15 tiêu chuẩn vẫn có các phím vật lý như trên dòng iPhone 14. iPhone 15 Pro cũng có một nút Action mới, có thể tùy chỉnh thay cho thanh gạt rung và đi kèm nút âm lượng duy nhất. Cùng chờ xem nhé!</p>'),
(15, 'tintuc15.jpg', 'Galaxy S24 Ultra sẽ có màn hình 144Hz siêu mượt?', '<p>Samsung đã sẵn sàng để đưa trải nghiệm chơi game của người dùng lên một tầm cao mới với Galaxy S24 Ultra.</p>\r\n\r\n<p>Theo tin đồn mới nhất, công ty Hàn Quốc dường như đang có kế hoạch tích hợp màn hình 144Hz cho mẫu flagship tiếp theo của mình, qua đó trở thành điện thoại Galaxy đầu tiên của tính năng này.</p>\r\n\r\n<p>Màn hình tốc độ làm mới 144Hz sẽ hiển thị hình ảnh động mượt mà hơn và mang đến trải nghiệm chơi game tuyệt vời hơn cho người dùng. Màn hình smartphone hỗ trợ tần số quét cao đang ngày càng trở nên phổ biến trong những năm gần đây, với một số thiết bị thậm chí còn có tốc độ làm mới cao tới 240Hz.</p>\r\n\r\n<p>Theo các báo cáo gần đây, dòng Galaxy S24 có thể sở hữu kết nối vệ tinh, tương tự như những gì Apple và Huawei hiện đang cung cấp cho các điện thoại của họ. Mặc dù Samsung vẫn chưa giới thiệu tính năng này cho các điện thoại Galaxy của mình, nhưng người đứng đầu đơn vị MX (Trải nghiệm di động) của công ty cho biết đây là tính năng mà họ đang tích cực xem xét.</p>\r\n\r\n<p>Ngoài ra, Galaxy S24 series nhiều khả năng sẽ được cung cấp sức mạnh bởi con chip Snapdragon 8 Gen 3 chưa được công bố, hứa hẹn mang đến hiệu suất vượt trội so với thế hệ trước. Galaxy S24 Ultra cũng được đồn đại có hệ thống camera cải tiến, với cảm biến chính 200MP đi kèm với các máy ảnh tele được nâng cấp khả năng zoom quang học.</p>\r\n\r\n<p>Về ngày ra mắt, Samsung sẽ không ra mắt loạt flagship Galaxy S tiếp theo của mình cho đến đầu năm sau. Cùng chờ xem nhé!</p>'),
(16, 'tintuc16.jpg', 'Xiaomi 13 Ultra sẽ ra mắt vào ngày 17 tháng 4?', '<p>Ngày ra mắt Xiaomi 13 Ultra đang đến rất gần, theo thông tin mới nhất được đăng tải trên Weibo.</p>\r\n\r\n<p>Tháng 8 năm ngoái, Lei Jun – CEO của Xiaomi đã xác nhận sẽ ra mắt Xiaomi 13 Ultra trong tương lai. Đồng thời, ông cũng tuyên bố rằng thiết bị này sẽ được phát hành tại Trung Quốc lẫn thị trường quốc tế.</p>\r\n\r\n<p>Mới đây, một poster được lan truyền trên internet đã vô tình tiết lộ thời điểm ra mắt chính thức của Xiaomi 13 Ultra, cụ thể là ngày 17/4 sắp tới. Buổi ra mắt sẽ được tổ chức tại Trung Quốc, bắt đầu từ 7 giờ tối, theo múi giờ GMT+8.</p>\r\n\r\n<p>Hiện tại, vẫn chưa rõ thông tin này liệu có chính xác hay không. Tuy nhiên, chuyên gia rò rỉ SnoopyTech trước đó cũng đã từng đề cập đến việc Xiaomi 13 Ultra sẽ được tung ra vào tháng 5.</p>\r\n\r\n\r\n\r\n<p>Nếu mốc thời gian nói trên tương ứng với sự kiện ra mắt Xiaomi tại thị trường quốc tế, thì khả năng cao, thiết bị này sẽ được giới thiệu tại Trung Quốc vào tháng 4 này.</p>\r\n\r\n<p>\r\nCho đến thời điểm hiện tại, các thông tin liên quan đến Xiaomi 13 Ultra chủ yếu là thông số kỹ thuật. Máy sẽ đi kèm với sạc có dây 90W, sạc không dây 50W, chipset Snapdragon 8 Gen 2. Thiết bị sẽ sở hữu màn hình OLED, độ phân giải QHD+ LTPO, cùng hệ thống camera đến từ Leica và chạy hệ điều hành Android 13 với giao diện MIUI 14 khi bán ra.</p>'),
(17, 'tintuc17.jpg', 'Galaxy S23 Ultra “hạ đo ván” iPhone 14 Pro Max và Pixel 7 Pro trong bài kiểm tra hiệu năng', '<p>Trong bài thử nghiệm hiệu năng đến từ kênh YouTube “In Depth Tech Reviews”, Galaxy S23 Ultra đã giành chiến thắng thuyết phục so với đối thủ iPhone 14 Pro Max và Pixel 7 Pro.</p>\r\n\r\n<p>Trong bài thử nghiệm, người thực hiện đã sử dụng các tác vụ hiệu năng cao trong suốt 30 phút để đánh giá hiệu năng, thời lượng pin và nhiệt độ của sản phẩm. Các tác vụ bao gồm sử dụng đồng thời họp trực tuyến trên nền tảng Microsoft Team, xem video 4K trên YouTube ở chế độ P2P, sử dụng Google Map với điều hướng và chơi Asphalt 9.</p>\r\n\r\n<p>Trong suốt quá trình kiểm tra, Galaxy S23 Ultra không hề gặp bất kỳ sự cố nào. Trong khi đó, iPhone 14 Pro Max và Pixel 7 Pro lần lượt thất bại ở phút 19 và phút 14:24. Với Pixel 7 Pro, chiếc điện thoại đã bị rớt mạng 2 lần và báo quá nhiệt, còn iPhone 14 Pro Max gặp tình trạng giật lag nghiêm trọng.</p>\r\n\r\n<p>Về độ sáng, iPhone 14 Pro Max là chiếc điện thoại đầu tiên bị giảm sáng ngay từ 4 phút 28 giây. Sau đó, tới Pixel 7 Pro bị giảm sáng ở 5 phút 24 giây và cuối cùng là Galaxy S23 Ultra ở 11 phút 05 giây.</p>\r\n\r\n\r\n<p>Ngoài ra, Galaxy S23 Ultra chỉ đạt mức nhiệt độ thấp nhất là 47.4 độ C, trong khi iPhone 14 Pro Max chạm ngưỡng 49.5 độ C. Tuy nhiên, Galaxy S23 Ultra lại sử dụng nhiều năng lượng hơn khi đã tiêu hao đến 10% pin, còn đại diện đến từ Apple chỉ tốn 7%.\r\n</p>\r\n<p>\r\nBài thử nghiệm cho thấy, Galaxy S23 Ultra mang lại hiệu năng vượt trội và khả năng xử lý đa tác vụ rất ấn tượng. Sản phẩm có thể duy trì ổn định hiệu năng tối đa và nhiệt độ thấp trong thời gian dài.</p>\r\n\r\n<p>Còn đối với iPhone 14 Pro Max đã gặp tình trạng giật lag nghiêm trọng và gia tăng nhiệt độ đáng kể trong suốt bài kiểm tra. Điều này cho thấy việc sử dụng năng lượng của Apple vẫn còn khá cao. Bên cạnh đó, Pixel 7 Pro cho thấy hiệu năng thấp hơn đáng kinh ngạc, ngay từ khoảng phút thứ 15 điện thoại đã gặp tình trạng quá nhiệt và không thể phục hồi nhanh chóng.</p>\r\n<p>\r\nNhìn chung, Galaxy S23 Ultra vẫn là lựa chọn tuyệt vời cho người dùng yêu cầu hiệu suất cao và ổn định trong thời gian dài. Bài kiểm tra đã chứng minh khả năng quản lý tối ưu hiệu năng, nhiệt độ và mức sử dụng pin của sản phẩm so với các đối thủ khác trên thị trường.</p>'),
(18, 'tintuc18.jpg', 'Xuất hiện hình ảnh thực tế của ASUS ROG Phone 7\r\n', '<p>Mới đây, thiết kế của ASUS ROG Phone 7 đã được tiết lộ trên trang Twitter của Snoopy Tech.</p>\r\n\r\n<p>ASUS ROG Phone 7 series dự kiến ra mắt vào ngày 13 tháng 4. Dòng sản phẩm bao gồm ROG Phone 7, ROG Phone 7 Pro, ROG Phone 7D và ROG Phone 7 Ultimate. Dù ASUS chưa xác nhận bất kỳ thông tin nào về điện thoại ngoài việc tiết lộ ngày ra mắt tuy nhiên hình ảnh thực tế của ROG Phone 7 đã bị rò rỉ.</p>\r\n\r\n<p>Snoopy Tech đã đăng tải lên những hình ảnh thực tế của phiên bản tiêu chuẩn, cho thấy thiết kế của máy tương đồng với ROG Phone 6. Máy sẽ có mặt sau màu trắng cùng với một vài điểm nhấn. Chúng ta cũng có thể thấy đằng sau điện thoại còn có hệ thống đèn LED.</p>\r\n\r\n<p>Ở mặt trước, điện thoại có viền màn hình khá dày. Camera trước được đặt ở góc trên bên phải. Cổng USB Type-C và cổng cắm tai nghe 3.5 mm nằm ở cạnh dưới. Điện thoại cũng được trang bị loa kép đặt ở viền bezels trên và dưới. Nút nguồn và cụm phím tăng giảm âm lượng sẽ được đặt ở cạnh phải của điện thoại.</p>\r\n\r\n<p>Về thông số kĩ thuật, ASUS ROG Phone 7 có bộ vi xử lý Snapdragon 8 Gen 2 với ít nhất 16GB RAM. Khi bán ra điện thoại được cài đặt sẵn giao diện ROG trên nền hệ điều hành Android 13.</p>\r\n\r\n<p>Điện thoại dự kiến sẽ có màn hình AMOLED 6.78 inch độ phân giải Full HD +, tần số quét 165Hz, HDR10+ và tần suất lấy mẫu cảm ứng 720Hz. Dung lượng pin 6000mAh hỗ trợ sạc nhanh với công suất 65W.</p>'),
(19, 'tintuc19.jpg', 'Doanh số smartphone màn hình gập có thể đạt 48 triệu chiếc vào năm 2027', '<p>Smartphone màn hình gập là dòng điện thoại còn tương đối mới và hiện chỉ chiếm thị phần khá nhỏ. Tuy nhiên, có vẻ như các thiết bị này đang ngày càng trở nên phổ biến hơn.</p>\r\n\r\n<p>Giờ đây, một báo cáo mới vừa chia sẻ cho chúng ta những dự đoán về doanh số smartphone màn hình gập vào năm 2027.</p>\r\n\r\n\r\n\r\n<p>Theo một báo cáo của IDC, các lô hàng smartphone màn hình gập trên toàn cầu vào năm 2027 sẽ nhiều hơn 21.4 triệu chiếc so với năm 2023. Điều này đánh dấu mức tăng khổng lồ 50% so với con số 14.2 triệu chiếc đã được bán vào năm 2022. Báo cáo cho biết thêm rằng các lô hàng điện thoại gập sẽ đạt tổng cộng 48.1 triệu chiếc chỉ trong năm 2027. Nói cách khác, điều này đánh dấu tốc độ tăng trưởng kép hàng năm là 27.6% từ năm 2022 đến năm 2027.</p>\r\n\r\n<p>Mặt khác, các mẫu smartphone thông thường dự kiến ​​sẽ đạt 1322.9 triệu chiếc vào năm 2027, đánh dấu tốc độ tăng trưởng kép hàng năm là 2.1% trong cùng kỳ 5 năm. IDC ước tính rằng giá bán trung bình của điện thoại thông minh cũng sẽ giảm khoảng 6.8%. Ước tính này dựa trên việc các nhà sản xuất thực hiện các cải tiến về độ bền và chất lượng hoàn thiện cùng với việc nâng cấp phần mềm và phần cứng.</p>\r\n\r\n\r\n\r\n<p>Theo Anthony Scarsella, Anthony Scarsella, giám đốc nghiên cứu tại IDC: “Thị trường smartphone màn hình gập có doanh số cao hơn một chút so với dự báo trước đây khi người tiêu dùng bắt đầu đón nhận thiết kế mới. ASP giảm 10% đã giúp thị trường này tăng trưởng 75.5% vào năm 2022, do các điện thoại màn hình gập có giá bán hợp túi tiền hơn ở nhiều thị trường. Với việc có nhiều nhà sản xuất hơn tham gia cuộc đua năm nay, chúng tôi kỳ vọng thị trường màn hình gập sẽ là điểm sáng duy nhất vào năm 2023 với mức tăng trưởng 50.5%, trong khi tổng thị trường điện thoại thông minh giảm 1.1%.”</p>'),
(20, 'tintuc20.jpg', 'Vivo X Fold 2 sẽ ra mắt vào tháng 4 tới, cấu hình chi tiết được hé lộ', '<p>Thời gian qua, chúng ta đã được nhìn thấy khá nhiều thông tin rò rỉ về mẫu smartphone màn hình gập tiếp theo của Vivo, dự kiến sẽ có tên gọi là Vivo X Fold 2.</p>\r\n\r\n<p>Hôm nay, một nguồn đáng tin cậy vừa chia sẻ khung thời gian ra mắt cũng như thông số kỹ thuật chi tiết của điện thoại thông minh này.</p>\r\n\r\n<p>Theo đó, Phó chủ tịch phụ trách sản phẩm của Vivo, Huang Tao, đã tiết lộ trong một bài đăng trên Weibo rằng, Vivo X Fold 2 sắp ra mắt sẽ được giới thiệu tại Boao Forum 2023. Ông nói thêm rằng, các rò rỉ và hình ảnh thực tế về mẫu smartphone màn hình gập này có thể xuất hiện trước khi nó ra mắt vào tháng 4. Đáng tiếc là ngày ra mắt chính xác của smartphone Vivo mới vẫn chưa được hé lộ.</p>\r\n\r\n<p>Ngoài ra, leaker nổi tiếng Digital Chat Station đã tiết lộ thông số kỹ thuật của điện thoại. Theo đó, Vivo X Fold 2 sẽ là smartphone màn hình gập đầu tiên trên thế giới sử dụng SoC Snapdragon 8 Gen 2 mạnh mẽ. Điện thoại còn sở hữu viên pin 4,800 mAh với hỗ trợ sạc nhanh 120W. Ngoài ra, nó dự kiến ​​sẽ trang bị camera sử dụng cảm biến Sony IMX866, OIS và V2 ISP, giống như máy ảnh 50MP được tìm thấy trên Vivo X90 và iQOO 11 Pro.</p>\r\n\r\n<p>Cùng với Vivo X Fold 2, Vivo dường như cũng đang làm việc trên chiếc smartphone màn hình gập dọc đầu tiên của mình. Điện thoại có tên là Vivo X Flip và dự kiến sẽ là đối thủ cạnh tranh chính của Samsung Galaxy Z Flip4. Cùng chờ xem nhé!</p>');

-- --------------------------------------------------------

--
-- Table structure for table `tkadmin`
--

DROP TABLE IF EXISTS `tkadmin`;
CREATE TABLE IF NOT EXISTS `tkadmin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `TenTK` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  `MatKhau` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_vietnamese_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_vietnamese_ci;

--
-- Dumping data for table `tkadmin`
--

INSERT INTO `tkadmin` (`id`, `TenTK`, `MatKhau`) VALUES
(1, 'admin', '123123');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ctdh`
--
ALTER TABLE `ctdh`
  ADD CONSTRAINT `ctdh_ibfk_1` FOREIGN KEY (`MaDH`) REFERENCES `donhang` (`MaDH`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ctdh_ibfk_2` FOREIGN KEY (`MaDT`) REFERENCES `dienthoai` (`MaDT`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `dienthoai`
--
ALTER TABLE `dienthoai`
  ADD CONSTRAINT `dienthoai_ibfk_1` FOREIGN KEY (`MaHang`) REFERENCES `hang_dt` (`MaHang`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
