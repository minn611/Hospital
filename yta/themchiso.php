<?php
session_start();
?>
<?php
$level = $_SESSION['levelyt'];
if ($level == 'yta') {
?>
<?php
$ten = $_SESSION['tenyt'];
$ma = $_SESSION['tdnyt'];
echo "XIN CHÀO Y TÁ $ten - $ma";
?>
<!DOCTYPE html>
<html>
<head>
	<title>THÊM THÔNG TIN KHÁM BỆNH</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<a href="logout.php"><button>ĐĂNG XUẤT</button></a>
<?php
require_once("../admin/lib/connection.php");
?>
<?php
if (isset($_POST['them'])) {
$mabn = $_POST['mabn'];
$ngay = $_POST['ngay'];
$mach = $_POST['mach'];
$nhietdo = $_POST['nhietdo'];
$huytap1 = $_POST['huytap1'];
$huytap2 = $_POST['huytap2'];
$nhiptho = $_POST['nhiptho'];
$can = $_POST['can'];
$cao = $_POST['cao'];
$BMI = $can / ($cao * $cao);
$huyetap = "$huytap1 / $huytap2";
$dbn = "INSERT INTO `chiso` (`mabn`, `ngay`, `mach`, `nhietdo`, `huyetap`, `nhiptho`, `cannang`, `chieucao`, `BMI`) VALUES ('$mabn', '$ngay', '$mach', '$nhietdo', '$huyetap', '$nhiptho', '$can', '$cao', '$BMI')";
mysqli_query($conn, $dbn)
?>
<script type="text/javascript">
		alert("ĐÃ THÊM CHỈ SỐ THÀNH CÔNG");
		window.location="timthemchiso.php";
</script>
<?php
}

?>
<?php
if (isset($_POST["tim"])) {
	$tima = $_POST["bacsi"];
	$ngay = $_POST['ngaykham'];
	 $query="SELECT * FROM `chiso` WHERE mabn = '$tima' AND ngay = '$ngay'";
     $results=mysqli_query($conn,$query);
     $num = mysqli_num_rows($results);
     if ($num == 0) {
     $ngay = $_POST['ngaykham'];
     $tima = $_POST["bacsi"];
     
?>
<form action="themchiso.php" method="post">
	<table>
		<tr>
			<td>MÃ BỆNH NHÂN</td>
			<td><input type="text" name="mabn" value="<?php echo $tima; ?>" readonly></td>
		</tr>
		<tr>
			<td>NGÀY</td>
			<td><input type="text" name="ngay" value="<?php echo $ngay; ?>" readonly></td>
		</tr>
		<tr>
			<td>MẠCH</td>
			<td><input type="number" name="mach"> lần/phút</td>
		</tr>
		<tr>
			<td>NHIỆT ĐỘ</td>
			<td><input type="number" name="nhietdo"> °C</td>
		</tr>
		<tr>
			<td>Huyết Áp</td>
			<td><input type="number" name="huytap1">/<input type="number" name="huytap2"> mmHg</td>
		</tr>
		<tr>
			<td>NHỊP THỞ</td>
			<td><input type="number" name="nhiptho"> lần/phút</td>
		</tr>
		<tr>
			<td>CÂN NẶNG</td>
			<td><input type="number" name="can"> kg</td>
		</tr>
		<tr>
			<td>CHIỀU CAO</td>
			<td><input type="number" name="cao"> m</td>
		</tr>
		<tr>
			<td><input type="submit" name="them" value="THÊM CHỈ SỐ"></td>
			<td></td>
		</tr>
	</table>
</form>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
<a href="timthemchiso.php"><button>QUAY LẠI TÌM</button></a>
<?php
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Này Đã Chỉ Số Trong Ngày Khám Này. Nếu Muốn Quay Lại Thì Nhấn OK Để Quay Lại.");
		window.location="timthemchiso.php";
</script>
<?php
}
}

?>
<?php
}else{
	header("location:../loginyt.php");
}
?>
<a href="timthemchiso.php"><button>QUAY LẠI TRANG TÌM</button></a>
</body>
</html>

