-- phpMyAdmin SQL Dump
-- version 4.8.5
-- https://www.phpmyadmin.net/
--
-- Máy chủ: localhost:3306
-- Phiên bản máy phục vụ: 10.3.14-MariaDB
-- Phiên bản PHP: 7.3.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `benhvien`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `anh`
--

CREATE TABLE `anh` (
  `id` int(225) NOT NULL,
  `tenanh` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `anh`
--

INSERT INTO `anh` (`id`, `tenanh`) VALUES
(1, '$image_name'),
(2, '1553945903.png'),
(3, '1553946949.png'),
(4, '1554463745.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bacsi`
--

CREATE TABLE `bacsi` (
  `mabs` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tenbs` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `khoa` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `sdtbs` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `matkhaubs` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bacsi`
--

INSERT INTO `bacsi` (`mabs`, `tenbs`, `khoa`, `sdtbs`, `matkhaubs`) VALUES
('BS001', 'Vũ Quang Huy', 'Khoa Nội', '0987426125', 'BS001'),
('BS0002', 'Trần Anh Tuấn', 'Khoa Nội', '0896302148', 'BS0002');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bacsixn`
--

CREATE TABLE `bacsixn` (
  `mabs` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tenbs` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `khoa` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `sdtbs` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `matkhaubs` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bacsixn`
--

INSERT INTO `bacsixn` (`mabs`, `tenbs`, `khoa`, `sdtbs`, `matkhaubs`) VALUES
('BSXN0001', 'Nguyễn Anh Tú', 'Xét Nghiệm', '0358960145', 'BSXN0001');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `benhnhannoitru`
--

CREATE TABLE `benhnhannoitru` (
  `mabn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `matkhau` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `hotenbn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `ngaysinhbn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `nghenghiepbn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `dantocbn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `diachibn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `noilamviecbn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `doituongbn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `sothebhyt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thoihanthebhyt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `doituongkhac` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tennguoinha` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `sdtnguoinha` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `diachinguoinha` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `gioitinh` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `bacsiphutrach` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `trangthai` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `ngaynhapvien` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `benhnhannoitru`
--

INSERT INTO `benhnhannoitru` (`mabn`, `matkhau`, `hotenbn`, `ngaysinhbn`, `nghenghiepbn`, `dantocbn`, `diachibn`, `noilamviecbn`, `doituongbn`, `sothebhyt`, `thoihanthebhyt`, `doituongkhac`, `tennguoinha`, `sdtnguoinha`, `diachinguoinha`, `gioitinh`, `bacsiphutrach`, `trangthai`, `ngaynhapvien`) VALUES
('$mabn', '$mabn', '$tenbn', '$ngaysinhbn', '$nghenghiepbn', '$dantocbn', '$diachibn', '$noilamviecbn', '$doituongbn', '$sobhyt', '$hanbhyt', '$khacdoituong', '$tennhbn', '$sdtnhbn', '$diachinh ', '$gioitinhbn', 'BS001', 'Đã Xuất Viện', '2019-03-25'),
('BN0001', 'BN0001', 'Nguyễn Danh Tài', '1979-10-08', 'Giáo Viên', 'Kinh', '0, Yên Mỹ, Dương Quang, Gia Lâm, Hà Nội', 'THPT Ánh Dương', 'BHYT', 'HS104635714146353', '31/12/2019', '', 'Nguyễn Thị Thanh Hương', '0963714034', '0, Yên Mỹ, Dương Quang, Gia Lâm, Hà Nội ', 'Nam', 'BS001', 'Đã Xuất Viện', '2019-03-01'),
('MSBN0003', 'MSBN0003', 'Đào Ngọc Ánh', '1986-08-15', 'Giáo Viên', 'Kinh', '0, Bình Trù, Dương Quang, Gia Lâm, Hà Nội', 'THCS Dương Quang', 'Thu phí', '0', '0', '0', 'Đào Ngọc Huyền', '0489602514', '0, Bình Trù, Dương Quang, Gia Lâm, Hà Nội ', 'Nữ', 'BS001', 'Đã Xuất Viện', ''),
('BN00004', 'BN00004', 'Đào Ngọc Ánh', '2008-09-18', 'Học Sinh', 'Kinh', '12, Nguyễn Chí Linh, Trâu Quỳ, Gia Lâm, Hà Nội', 'THCS Trâu Quỳ', 'Thu phí', '0', '0', '0', 'Đào Anh Vũ', '0489632047', '12, Nguyễn Chí Linh, Trâu Quỳ, Gia Lâm, Hà Nội ', 'Nữ', 'BS001', 'Đang Điều Trị', ''),
('BN00005', 'BN00005', 'Trần Xuân Huy ', '2007-04-21', 'Học Sinh ', 'Kinh ', '0, Bình Trù , Dương Quang , Gia Lâm , Hà Nội ', 'THCS Dương Quang ', 'BHYT', 'HS0316082573604 ', '1/1/2020', '0', 'Nguyễn Hà Linh ', '0471307480', '0, Bình Trù , Dương Quang , Gia Lâm , Hà Nội  ', 'Nam', 'BS001', 'Đang Điều Trị', ''),
('BN00006', 'BN00006', 'Đào Trung Quốc Anh', '2006-12-09', 'Học Sinh', 'Kinh', '34, Yên Bình, Dương Xá, Gia Lâm, Hà Nội', 'THCS ÁNH DƯƠNG', 'BHYT', 'HS0352618493025', '1/1/2020', '0', 'Đào Trung Thành', '0537280194', '34, Yên Bình, Dương Xá, Gia Lâm, Hà Nội ', 'Nam', 'BS001', 'Đã Xuất Viện', ''),
('BN00007', 'BN00007', 'Nguyễn Anh Tú', '2002-09-18', 'Học Sinh', 'Kinh', '56, Quang Trung, Dương Quang, Gia Lâm, Hà Nội', 'THPT Ánh Dương', 'Thu phí', '0', '0', '0', 'Đào Anh Thư', '059632148', '56, Quang Trung, Dương Quang, Gia Lâm, Hà Nội ', 'Nam', 'BS0002', 'Đã Xuất Viện', ''),
('BN00008', 'BN00008', 'Nguyễn Trung Anh', '2000-08-15', 'Học Sinh', 'Kinh', ', Đề Trụ, Dương Quang, Gia Lâm, Hà Nội', 'Đại Học Bách Khoa Hà Nội', 'BHYT', 'SV0258963158014', '31/12/2020', '0', 'Nguyễn Anh Tuấn', '0489632014', ', Đề Trụ, Dương Quang, Gia Lâm, Hà Nội ', 'Nam', 'BS001', 'Đang Điều Trị', ''),
('BN00009', 'BN00009', 'Nguyễn Danh Tú', '2005-03-25', 'Học Sinh', 'Kinh', '54, Yên Bình, Dương Xá, Gia Lâm, Hà Nội', 'THCS ÁNH DƯƠNG', 'Thu phí', '0', '0', '0', 'Nguyễn Danh Hùng', '0537289014', '54, Yên Bình, Dương Xá, Gia Lâm, Hà Nội ', 'Nam', 'BS0002', 'Đã Xuất Viện', ''),
('BN000010', 'BN000010', 'Nguyễn Anh Tài', '2000-08-15', 'Sinh Viên', 'Kinh', ', Quang Trung, Dương Quang, Gia Lâm, Hà Nội', 'Đại Học Bách Khoa Hà Nội', 'BHYT', 'SV05896325148520', '1/1/2020', '0', 'Nguyễn Anh Tú', '0596320148', ', Quang Trung, Dương Quang, Gia Lâm, Hà Nội ', 'Nam', 'BS001', 'Đã Xuất Viện', '2019/03/25'),
('BN000011', 'BN000011', 'Nguyễn Anh Khôi', '1980-04-25', 'Giáo Viên', 'Kinh', ', Yên Bình, Dương Xá, Gia Lâm, Hà Nội', 'THCS ÁNH DƯƠNG', 'Thu phí', '0', '0', '0', 'Nguyễn Thành Long', '0647891035', '45, Yên Phú, Tân Bình, Hoàng Mai, Hà Nội ', 'Nam', 'BS001', 'Đang Điều Trị', '2019/03/28');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chiso`
--

CREATE TABLE `chiso` (
  `mabn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `ngay` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `mach` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `nhietdo` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `huyetap` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `nhiptho` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `cannang` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `chieucao` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `BMI` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `chiso`
--

INSERT INTO `chiso` (`mabn`, `ngay`, `mach`, `nhietdo`, `huyetap`, `nhiptho`, `cannang`, `chieucao`, `BMI`) VALUES
('$mabn', '$ngay', '$mach', '$nhietdo', '$huyetap', '$nhiptho', '$can', '$cao', '$huyetap'),
('BN00006', '2019-03-19', '48', '37', '60 / 70', '12', '48', '165', '60 / 70'),
('MSBN0003', '2019-03-19', '50', '37', '60 / 120', '13', '48', '168', '60 / 120'),
('MSBN0003', '2019-03-19', '50', '37', '60 / 120', '13', '48', '169', '60 / 120'),
('MSBN0003', '2019-03-19', '2', '2', '2 / 2', '5', '5', '5', '0.2'),
('BN0001', '2019-03-19', '45', '75', '75 / 757', '57', '757', '757', '0.0013210039630119'),
('BN00006', '2019-03-20', '48', '37', '60 / 80', '14', '48', '149', '0.0021620647718571'),
('BN00007', '2019-03-20', '48', '37', '120 / 60', '12', '48', '171', '0.0016415307274033'),
('BN00006', '2019-03-21', '48', '37', '120 / 60', '15', '48', '169', '0.0016806134238997'),
('BN00006', '2019-03-22', '48', '37', '60 / 70', '15', '48', '158', '0.0019227687870534'),
('BN00006', '2019-03-23', '48', '37', '120 / 60', '13', '48', '155', '0.0019979188345473'),
('BN00008', '2019-03-23', '46', '38', '120 / 70', '15', '48', '159', '0.0018986590720304'),
('BN00009', '2019-03-25', '49', '37', '120 / 80', '10', '37', '159', '0.0014635497013568'),
('BN000011', '2019-03-28', '49', '37', '100 / 60', '13', '49', '168', '0.0017361111111111');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chuadoan`
--

CREATE TABLE `chuadoan` (
  `mabn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `noichuyenden` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `kkb,capcuu` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `khivaodieutri` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `cachdieutri` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `benhchinh` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `benhkemtheo` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `taibien,bienchung` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `dieutri`
--

CREATE TABLE `dieutri` (
  `mabn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `benhchinh` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `benhkemtheo` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `phanbiet` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `huongdieutri` mediumtext COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `dieutri`
--

INSERT INTO `dieutri` (`mabn`, `benhchinh`, `benhkemtheo`, `phanbiet`, `huongdieutri`) VALUES
('$mabn', '   gbfdb', '  dfbdfhbdf', '  hdfhbfd', '  bdfbdf'),
('BN00006', '  Viêm Hệ Sinh Dục', '  0', '  0', '  Hằng Ngày vệ Sinh Hệ Sinh Dục\r\nXét Nghiệm Tinh Đồ Dịch Và Khám Nam Khoa Thường Xuyên'),
('BN00008', '  Viêm Hệ Sinh Dục', '  0', '  0', '  Khám Nam Khoa (hằng ngày) Và Xét Nghiệm Tinh Đồ Dịch (3 lần/tuần). Rửa hệ sinh dục hằng ngày'),
('BN00009', '  Đa chấn thương:\r\nTắc nghẽn Phổi\r\nGãy Xương Sườn\r\nTrệch Xương Tay Phải\r\nGãy Xương Chân Phải', '  0', '  0', '  Phẫu thuật'),
('BN000010', '  hdcweygfuhfre', '  ưefguwegfyuwefwe', '  fhewgfuywefwuiefwei', '  fewfywetfweufyew'),
('BN000011', '  Máu Tụ Não', '  0', '  Đau Đầu Dữ Dội', '  Phẫu thuật và dùng thuốc điều trị');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `donthuoc`
--

CREATE TABLE `donthuoc` (
  `mabn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `ngaybatdau` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `ngayketthuc` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `donthuoc` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `cachdung` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `donthuoc`
--

INSERT INTO `donthuoc` (`mabn`, `ngaybatdau`, `ngayketthuc`, `donthuoc`, `cachdung`) VALUES
('$mabn', '$ngaybd', '$ngaykt', '$ten', '$hd'),
('MSBN0003', 'dvdfv', 'fbdfbfd', 'vdfvdf', 'vfdvd'),
('BN0001', '2019-03-22', '2019-03-22', 'gbgfngf', 'gngfndfg'),
('', '2019-03-22', '2019-03-22', 'fbdfhfth', 'hgfhfg'),
('MSBN0003', '2019-03-22', '2019-03-22', 'bfgfg', 'gfngf'),
('', '2019-03-22', '2019-03-22', 'nghf', 'ghgfhfg'),
('BN00007', '2019-03-22', '2019-03-22', 'fdbdggh', 'bfgbf'),
(' BN00007', '2019-03-22', '2019-03-22', 'fdbfdbf', 'bfbf'),
('  BN00007', '2019-03-22', '2019-03-22', 'vbngfb', 'vnbgbfg'),
('BN00006', '2019-03-22', '2019-03-22', 'Hoạt Huyết Dưỡng Não', 'Tối 1 Sáng 1 Sau Ăn'),
('BN00006', '2019-03-22', '2019-03-22', 'Bổ Vitamin', 'Tối 1 Sau Ắn'),
('BN00006', '2019-03-22', '2019-03-22', 'Giảm Đau', 'Tối 1 Sau Ăn'),
('BN00006', '2019-03-22', '2019-03-23', 'Sát Trùng Hệ Sinh Dục', 'Sáng Rửa 1 Lần Tối Rửa 1 Lần'),
('BN00008', '2019-03-23', '2019-03-23', 'Thuốc Hạ Sốt', 'Uống 1 Lần (Tối) Sau Ăn'),
('BN00008', '2019-03-23', '2019-03-24', 'Rửa hệ sinh dục nam', 'Rửa sáng 1 tối 1 lần'),
('BN0001', '2019-03-28', '2019-03-31', 'Hoạt huyết dưỡng não', 'Sáng 1 Tối 1 sau ăn (uống)'),
('BN0001', '2019-03-28', '2019-03-31', 'Metorin', 'Tối 1 sau ăn (uống)'),
('BN000011', '2019-03-28', '2019-03-28', 'Hoạt huyết dưỡng não', 'Sáng 1 Tối 1 sau ăn (uống)'),
('BN000011', '2019-03-28', '2019-03-28', 'Metorin', 'Tối 1 sau ăn (uống)');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `giuong`
--

CREATE TABLE `giuong` (
  `magiuong` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `phong` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `khoa` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `loaigiuong` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khambenh`
--

CREATE TABLE `khambenh` (
  `mabn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `ngay` date NOT NULL,
  `khamtoanthan` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tuanhoan` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `hohap` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tieuhoa` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `than-tietnieu-sinhduc` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thankinh` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `co-xuong-khop` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tai-mui-hong` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `rang-ham-mat` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `mat` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `noitiet` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `xetnghiem` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tomtatketquaxn` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tomtatbenhan` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `khambenh`
--

INSERT INTO `khambenh` (`mabn`, `ngay`, `khamtoanthan`, `tuanhoan`, `hohap`, `tieuhoa`, `than-tietnieu-sinhduc`, `thankinh`, `co-xuong-khop`, `tai-mui-hong`, `rang-ham-mat`, `mat`, `noitiet`, `xetnghiem`, `tomtatketquaxn`, `tomtatbenhan`) VALUES
('BN00004', '2019-03-17', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('$mabn', '2019-03-14', '$toanthan', '$tuanhoan', '$hohap', '$tieuhoa', '$thantietnieusinhduc', '$thankinh', '$coxuongkhop', '$taimuihong', '$ranghammat', '$mat', '$noitiet', '$xetnghiem', '$ketqua', '$tomtat'),
('BN00004', '2019-08-15', 'vfdsbfdb', 'bfgbfdhg', 'gfbfngđf', 'ggfhdfhgf', 'fdhfdhfg', 'fdhgfhdf', 'gfhfdhfg', 'gfhfdhfdg', 'gfhfghfg', 'ghgfhfghgf', 'gfhfdhfd', 'ghfghfghf', 'hgfhfdhfd', 'ghfghfdhdf'),
('$mabn', '2019-03-17', '1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14'),
('BN0001', '2019-03-17', 'Bình thường ', 'Bình thường ', 'Có dấu hiệu tắc nghẽn phổi ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', '0', '0', 'Không ', 'Chụp X-quang phổi ', 'X-quang: tắc nghẽn phổi ', '0'),
('BN00005', '2019-03-17', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Vẹo Cột Sống\r\nGãy Xương Tay Phải', 'Bình Thường', '0', 'Bình Thường', 'Bình Thường', 'Chụp X-Quang Tay Phải\r\nChụp X-Quang Cột Sống', 'Chụp X-Quang Cột Sống: Vẹo Cột Sống\r\nChụp X-Quang Tay Phải: Gãy Xương Tay Phải', 'Vẹo Cột Sống\r\nGãy Xương Tay Phải\r\nCác Cơ Quan Khác Bình Thường\r\n'),
('BN00006', '2019-03-18', 'Bình thường ', 'Bình thường ', 'Hô hấp kém ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'Bình thường ', 'X-Quang phổi ', 'X-Quang phổi: Tắc Nghẽn Phổi Gây Khó Thở', 'Phổi:Bị Tắc Nghẽn Gây Khó Thở\r\nCác cơ quan khác bình thường'),
('BN00006', '2019-03-19', 'Toàn thân trầy xước nhẹ', 'bình thường', 'bình thường', 'bình thường', 'bình thường', 'bình thường', 'bình thường', 'bình thường', 'bình thường', 'bình thường', 'bình thường', '0', '0', 'Toàn thân trầy xước nhẹ'),
('BN00006', '2019-03-21', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Khám Nam Khoa', 'Khám Nam Khoa: Bình Thường', 'Bình Thường. Không có bất thường trong hệ sinh dục. Chính thức khỏi bệnh.'),
('BN00006', '2019-03-22', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', '0', '0', 'Bình Thường'),
('BN00008', '2019-03-23', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Vẫn Có Hiện Tượng Viêm.', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Khám Nha Khoa\r\nTinh Đồ Dịch', 'Khám Nam Khoa:Vẫn Còn Hiện Tượng Viêm\r\n\r\nTinh Đồ Dịch:', 'Viêm Hệ Sinh Dục Gây Sốt Nhẹ (38).\r\nCác Bộ Phận Khác Bình Thường'),
('BN00009', '2019-03-24', 'Trầy Xước Toàn Thân', 'Bình Thường', 'Hơi Thở Yếu', 'Bình Thường', 'Hệ Sinh Dục Bị Chấn Thương Nhẹ', 'Chấn Thương Nhẹ. Máu Tụ Não Nhẹ. Không cần phẫu thuật', 'Gãy xươn sườn\r\nTrệch xương tay phải\r\nGãy xương chân phải', 'Bình thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'X-Quang Toàn Thân', 'Đa Chấn Thương', 'Đa Chấn Thương'),
('BN000011', '2019-03-28', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'Bình thường', 'CT Não', 'CT Não: Máu Tụ Não', 'Máu Tụ Ở Não. Các cơ quan khác thì bình thường'),
('BN000011', '2019-03-31', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', 'Bình Thường', '0', '0', 'Bình Thường');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khoa`
--

CREATE TABLE `khoa` (
  `makhoa` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tenkhoa` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `kqxetnghiem`
--

CREATE TABLE `kqxetnghiem` (
  `mabn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `maxn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `ngayxn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tenkq` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `kqxetnghiem`
--

INSERT INTO `kqxetnghiem` (`mabn`, `maxn`, `ngayxn`, `tenkq`) VALUES
('$mabn', '$ngaybd', '$ngaykt', ''),
('BN0001', 'XNM', '2019-03-31', ''),
('$mabn', '$ngaybd', '$ngaykt', ''),
('BN0001', 'XNM', '2019-03-30', ''),
('BN0001', 'XNM', '2019-03-28', ''),
('BN0001', 'XNM', '2019-03-22', ''),
('BN0001', 'XNM', '2019-03-27', ''),
('BN0001', 'XNM', '2019-03-14', ''),
('BN00004', 'XNM', '2019-03-31', '1554465858.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `letan`
--

CREATE TABLE `letan` (
  `malt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tenlt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `sdtlt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `matkhault` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `letan`
--

INSERT INTO `letan` (`malt`, `tenlt`, `sdtlt`, `matkhault`) VALUES
('LT001', 'Nguyễn Anh Thư', '0259630148', 'LT001');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaixetnghiem`
--

CREATE TABLE `loaixetnghiem` (
  `maxn` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tenxn` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `soluongthamso` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loaixetnghiem`
--

INSERT INTO `loaixetnghiem` (`maxn`, `tenxn`, `soluongthamso`) VALUES
('XNM', 'Xét Nghiệm Máu (18 công thức)', '2');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loaixn`
--

CREATE TABLE `loaixn` (
  `maxn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tenxn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `gia` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `loaixn`
--

INSERT INTO `loaixn` (`maxn`, `tenxn`, `gia`) VALUES
('XNM', 'Xét Nghiệm Máu (18 công thức)', '100000');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `lydovahoibenh`
--

CREATE TABLE `lydovahoibenh` (
  `mabn` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `lydovaovien` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `quatrinhbenhly` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tieusubenhbanthan` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `dacdiem` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tieusubenhgiadinh` mediumtext CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `lydovahoibenh`
--

INSERT INTO `lydovahoibenh` (`mabn`, `lydovaovien`, `quatrinhbenhly`, `tieusubenhbanthan`, `dacdiem`, `tieusubenhgiadinh`) VALUES
('BN0001', ' dfvdfvdfvbdfgvjdfgvdjfgvdgvdjvgsjdgvhsdgvesdyuvgsdygvyusteyfgeywvgfdgvuudfgrvuiegvuergvuergvuieirgvuerhgvuergvuergvuergvưeguvewyuwevuiuvfudgdgfhgdhfghgfgfdhfgikhfihsfusgrfsrgfyhresyghdghdfgvhdgrhghfdghfgdhgfdhgdhd ', ' 0 ', ' 0 ', ' 0 ', ' 0 '),
('', '0', '0', '0', '0', '0'),
('', '0', '0', '0', '0', '0'),
('', '1', '1', '1', '1', '1'),
('', '1', '1', '1', '1', '1'),
('', '1', '1', '1', '1', '1'),
('BN00004', '  dfdgfgrt', '  gfdgrtg', '  fdgdrgr', '  gfdgrdtg', '  tgdf'),
('MSBN0003', 'gbdggf', 'fgndfngng', 'fdnfnjth', 'gbfndfng', 'fdbsfbdngf'),
('BN00005', '  Ghhhh', '  Hgghjj', '  VuAnhTu CôVân ', '  Jvjcùufù', '  Cjcj hggcg o '),
('BN00006', '   Viêm Hệ Sinh Dục ', 'Khởi Phát: Hơi Đau Vùng Hệ Sinh Dục\r\nDiễn Biến: Ngày Càng Đau\r\nĐiều Trị: Dùng Thuốc', '   0 ', '   0 ', '   0 '),
('BN00007', '', '', '', '', ''),
('BN00008', ' Viêm Hệ Sinh Dục Nam', '  ', '  0', '  0', '  0'),
('BN00009', '  Đa chấn thương do tai nạn', '  Khởi Phát: Đa chấn thương\r\nDiễn Biến: Ngày Càng Nặng', '  0', '  0', '  0'),
('BN000010', '', '', '', '', ''),
('BN000011', '  Đau đầu thành cơn (tùy từng lúc)', '  Lúc đầu đau nhẹ sau đó ngày càng đau rồi lại hết sau một lúc dài thì cơn đau lại tiếp tục', '  0', '  0', '  0');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phanphongbn`
--

CREATE TABLE `phanphongbn` (
  `mabn` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `phong` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ngayvao` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `trangthai` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phong`
--

CREATE TABLE `phong` (
  `maphong` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tenphong` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quanlinguoibenh`
--

CREATE TABLE `quanlinguoibenh` (
  `mabn` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thoigianvao` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `ngayvao` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tructiepvao` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `noigioithieu` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `vaoviendobenhlanthu` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `vaokhoa` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thoigianvaokhoa` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `chuyenkhoa` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thoigianchuyenkhoa` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `chuyenvien` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `chuyenvienden` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thoigianravien` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `cachravien` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `songaydieutri` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `quyen`
--

CREATE TABLE `quyen` (
  `id` int(225) NOT NULL,
  `quyen` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `quyen`
--

INSERT INTO `quyen` (`id`, `quyen`) VALUES
(1, 'admin'),
(2, 'bacsi'),
(3, 'yta'),
(4, 'letan');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thamsoxetnghiem`
--

CREATE TABLE `thamsoxetnghiem` (
  `maxn` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `tenphp` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tenthamso` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `donvi` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `chuan` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `ghichu` varchar(255) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `thamsoxetnghiem`
--

INSERT INTO `thamsoxetnghiem` (`maxn`, `tenphp`, `tenthamso`, `donvi`, `chuan`, `ghichu`) VALUES
('XNM', '1', 'BN', 'ML', '15', ''),
('XNM', '2', 'BGH', 'ML', '48', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thontinchung`
--

CREATE TABLE `thontinchung` (
  `mabn` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `giuong` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `soluutru` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `mayte` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tien`
--

CREATE TABLE `tien` (
  `mabn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tiendv` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tienxn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `tongtien` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `trangthai` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `ngaythanhtoan` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `tien`
--

INSERT INTO `tien` (`mabn`, `tiendv`, `tienxn`, `tongtien`, `trangthai`, `ngaythanhtoan`) VALUES
('$mabn', '0', '0', '0', 'Chưa Thanh Toán', ''),
('BN0001', '888000', '200000', '1088000', 'Chưa Thanh Toán', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tinhtrangravien`
--

CREATE TABLE `tinhtrangravien` (
  `mabn` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `ketquadieutri` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `giaiphaubenh` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `thoigiantuvong` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `nguyennhantuvong` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `khamnghiemtuthi` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `chuandoangiaiphaututhi` varchar(2000) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `quyen` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `name`, `email`, `quyen`) VALUES
(1, 'admin', '123456789098', 'V&#361; Quang Huy', 'vuquanghuydq1@gmail.com', 'admin');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vienphi`
--

CREATE TABLE `vienphi` (
  `id` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `giatien` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `vienphi`
--

INSERT INTO `vienphi` (`id`, `giatien`) VALUES
('1', '29600');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xetnghiem`
--

CREATE TABLE `xetnghiem` (
  `mabn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `ngay` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `maxn` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso1` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso2` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso3` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso4` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso5` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso6` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso7` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso8` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso9` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso10` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso11` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso12` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso13` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso14` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso15` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso16` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso17` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso18` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso19` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso20` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `thamso21` varchar(225) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xetnghiem`
--

INSERT INTO `xetnghiem` (`mabn`, `ngay`, `maxn`, `thamso1`, `thamso2`, `thamso3`, `thamso4`, `thamso5`, `thamso6`, `thamso7`, `thamso8`, `thamso9`, `thamso10`, `thamso11`, `thamso12`, `thamso13`, `thamso14`, `thamso15`, `thamso16`, `thamso17`, `thamso18`, `thamso19`, `thamso20`, `thamso21`) VALUES
('$mabn', '$ngaykt', '$ngaybd', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('BN0001', '2019-03-28', 'XNM', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('BN0001', '2019-03-28', 'XNM', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', ''),
('BN0001', '2019-03-28', 'XNM', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '', '');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `xuatvien`
--

CREATE TABLE `xuatvien` (
  `mabn` varchar(1200) COLLATE utf8_unicode_ci NOT NULL,
  `ketquadieutri` varchar(225) COLLATE utf8_unicode_ci NOT NULL,
  `ngayravien` varchar(1200) COLLATE utf8_unicode_ci NOT NULL,
  `songaydieutri` varchar(1200) COLLATE utf8_unicode_ci NOT NULL,
  `chuandoan` varchar(1200) COLLATE utf8_unicode_ci NOT NULL,
  `phuongphapdieutri` varchar(1200) COLLATE utf8_unicode_ci NOT NULL,
  `loidan` varchar(1200) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `xuatvien`
--

INSERT INTO `xuatvien` (`mabn`, `ketquadieutri`, `ngayravien`, `songaydieutri`, `chuandoan`, `phuongphapdieutri`, `loidan`) VALUES
('$mabn', 'Khỏi', '2019-03-27', '2', 'Bệnh Chính:    gbfdb; Bệnh Kèm Theo:   dfbdfhbdf; Phân Biệt:   hdfhbfd', '  bdfbdf', 'Tái Khám Sau 3 Tháng'),
('MSBN0003', 'Khỏi', '2019-03-27', '17982', 'Bệnh Chính: ; Bệnh Kèm Theo: ; Phân Biệt: ', '', 'Nhớ Ăn Uống Đầy Đủ'),
('BN000010', 'Đỡ, Giảm', '2019-03-27', '2', 'Bệnh Chính:   hdcweygfuhfre; Bệnh Kèm Theo:   ưefguwegfyuwefwe; Phân Biệt:   fhewgfuywefwuiefwei', '  fewfywetfweufyew', 'Nhớ Quay Lại Và Nhập Viện Sau 1 Tuần Nữa'),
('BN00009', 'Khỏi', '2019-03-28', '17983', 'Bệnh Chính:   Đa chấn thương:\r\nTắc nghẽn Phổi\r\nGãy Xương Sườn\r\nTrệch Xương Tay Phải\r\nGãy Xương Chân Phải; Bệnh Kèm Theo:   0; Phân Biệt:   0', '  Phẫu thuật', 'Tái Khám Sau 1 Tuần'),
('BN00007', 'Khỏi', '2019-03-28', '17983', 'Bệnh Chính: ; Bệnh Kèm Theo: ; Phân Biệt: ', '', 'Ăn uống đầy đủ'),
('BN00006', 'Khỏi', '2019-03-28', '17983', 'Bệnh Chính:   Viêm Hệ Sinh Dục; Bệnh Kèm Theo:   0; Phân Biệt:   0', '  Hằng Ngày vệ Sinh Hệ Sinh Dục\r\nXét Nghiệm Tinh Đồ Dịch Và Khám Nam Khoa Thường Xuyên', 'Tái Khám 3 Ngày Nữa\r\nNgày Tái Khám: 2/4/2019'),
('BN0001', 'Khỏi', '2019-03-31', '30', 'Bệnh Chính: ; Bệnh Kèm Theo: ; Phân Biệt: ', '', 'vfdbsbgbg'),
('BN0001', 'Khỏi', '2019-03-31', '30', 'Bệnh Chính: ; Bệnh Kèm Theo: ; Phân Biệt: ', '', 'vfhgfgh'),
('BN0001', 'Khỏi', '2019-03-31', '30', 'Bệnh Chính: ; Bệnh Kèm Theo: ; Phân Biệt: ', '', 'jtyjyryu');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `yta`
--

CREATE TABLE `yta` (
  `mayt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `tenyt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `sdtyt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL,
  `matkhauyt` varchar(225) CHARACTER SET utf8 COLLATE utf8_vietnamese_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `yta`
--

INSERT INTO `yta` (`mayt`, `tenyt`, `sdtyt`, `matkhauyt`) VALUES
('YT001', 'Đào Ngọc Ánh', '049632014', 'YT001');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `anh`
--
ALTER TABLE `anh`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `quyen`
--
ALTER TABLE `quyen`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `anh`
--
ALTER TABLE `anh`
  MODIFY `id` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `quyen`
--
ALTER TABLE `quyen`
  MODIFY `id` int(225) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
