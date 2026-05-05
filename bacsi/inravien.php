<?php
session_start();
?>
<?php
$level = $_SESSION['level'];
if ($level == 'bacsi') {
?>
<!DOCTYPE html>
<html>
<head>
	<title>IN GIẤY RA VIỆN</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once("lib/connection.php");
?>
<?php
if (isset($_POST['tim'])) {
$mabn = $_POST['bacsi'];
$sdh = "SELECT * FROM `benhnhannoitru` WHERE mabn = '$mabn'";
$queryb = mysqli_query($conn, $sdh);
$datab=mysqli_fetch_assoc($queryb);
$tenbn = $datab['hotenbn'];
$nsbn = $datab['ngaysinhbn'];
$gioitinhbn = $datab['gioitinh'];
$dantocbn = $datab['dantocbn'];
$nghenghiepbn = $datab['nghenghiepbn'];
$sothebhyt = $datab['sothebhyt'];
$thoihanbhyt = $datab['thoihanthebhyt'];
$diachibn = $datab['diachibn'];
$vaovien = $datab['ngaynhapvien'];
$bacsi = $datab['bacsiphutrach'];
$sfg = "SELECT * FROM `bacsi` WHERE mabs = '$bacsi'";
$query = mysqli_query($conn, $sfg);
$data=mysqli_fetch_assoc($query);
$khoa = $data['khoa'];
$tenbs = $data['tenbs'];
$sfgg = "SELECT * FROM `xuatvien` WHERE mabn = '$mabn'";
$queryn = mysqli_query($conn, $sfgg);
$datan=mysqli_fetch_assoc($queryn);
$ravien = $datan['ngayravien'];
$chuandoan = $datan['chuandoan'];
$phuongphapdieutri = $datan['phuongphapdieutri'];
$ketquadieutri = $datan['ketquadieutri'];
$loidan = $datan['loidan'];
?>
<table>
	<tr>
		<td style="width: 250px">BỘ Y TẾ</td>
		<td style="width: 300px">Cộng hòa Xã hội Chủ nghĩa Việt Nam</td>
		<td>Mã Số:......./............</td>
	</tr>
	<tr>
		<td>BỆNH VIỆN ÁNH DƯƠNG</td>
		<td>Độc lập - Tự do - Hạnh phúc</td>
		<td>Số lưu trữ:...........</td>
	</tr>
	<tr>
		<td>Khoa:<?php echo $khoa; ?></td>
		<td>....................................</td>
		<td></td>
	</tr>
	<tr>
		<td></td>
		<td style="font-size: 30px"><b>GIẤY RA VIỆN</b></td>
		<td></td>
	</tr>	
</table>
<table>
	<tr>
		<td>Tên Bệnh Nhân:</td>
		<td> <?php echo $tenbn; ?></td>
	</tr>
	<tr>
		<td>Ngày Sinh:</td>
		<td> <?php echo $nsbn; ?></td>
	</tr>
	<tr>
		<td>Giới tính:</td>
		<td> <?php echo $gioitinhbn; ?></td>
	</tr>
	<tr>
		<td>Dân tộc:</td>
		<td> <?php echo $dantocbn; ?></td>
	</tr>
	<tr>
		<td>Nghề nghiệp: </td>
		<td><?php echo $nghenghiepbn; ?></td>
	</tr>
	<tr>
		<td>Giá Trị Thẻ BHYT: đến ngày</td>
		<td><?php echo $thoihanbhyt; ?>;</td>
	</tr>
	<tr>
		<td>Số BHYT:</td>
		<td> <?php echo $sothebhyt; ?></td>

	</tr>
	<tr>
		<td>Địa chỉ:</td>
		<td> <?php echo $diachibn; ?></td>
		
	</tr>
	<tr>
		<td>Lúc vào viện:</td>
		<td> <?php echo $vaovien; ?></td>
		
	</tr>
	<tr>
		<td>Lúc ra viện:</td>
		<td> <?php echo $ravien; ?></td>
		
	</tr>
	<tr>
		<td>Chuẩn đoán:</td>
		<td> <?php echo $chuandoan; ?></td>
		
	</tr>
	<tr>
		<td>Phương pháp điều trị:</td>
		<td> <?php echo $phuongphapdieutri; ?></td>
		
	</tr>
	<tr>
		<td>Kết Quả:</td>
		<td> <?php echo $ketquadieutri; ?></td>
		
	</tr>
	<tr>
		<td>Lời Dặn:</td>
		<td> <?php echo $loidan; ?></td>
		
	</tr>
</table>
<table>
	<tr>
		<td style= "width: 200px;">Bác sĩ điều trị</td>
		<td style="height: 200px"></td>
		<td>Ngày .......tháng.......năm.........<br>
		    Giám Đốc Bệnh Viện</td>
	</tr>
	
	<tr>
		<td><?php echo $tenbs; ?></td>
		<td></td>
		<td>.......................</td>
	</tr>
</table>
<?php
}
?>
<?php
}else{
	header("location:../loginbs.php");
}
?>
</body>
</html>

