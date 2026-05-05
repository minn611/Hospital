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
	<title>THÊM THÔNG TIN KHÁM BỆNH</title>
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
if (isset($_POST['them'])) {
$mabn = $_POST['mabn'];
$ngaykham = $_POST['ngaykham'];
$toanthan = $_POST['toanthan'];
$tuanhoan = $_POST['tuanhoan'];
$hohap = $_POST['hohap'];
$tieuhoa = $_POST['tieuhoa'];
$thantietnieusinhduc = $_POST['than-tietnieu-sinhduc'];
$thankinh = $_POST['thankinh'];
$coxuongkhop = $_POST['co-xuong-khop'];
$taimuihong = $_POST['tai-mui-hong'];
$ranghammat = $_POST['rang-ham-mat'];
$mat = $_POST['mat'];
$noitiet = $_POST['noitiet'];
$xetnghiem = $_POST['xetnghiem'];
$ketqua = $_POST['ketqua'];
$tomtat = $_POST['tomtat'];
$dbn = "INSERT INTO `khambenh` (`mabn`, `ngay`, `khamtoanthan`, `tuanhoan`, `hohap`, `tieuhoa`, `than-tietnieu-sinhduc`, `thankinh`, `co-xuong-khop`, `tai-mui-hong`, `rang-ham-mat`, `mat`, `noitiet`, `xetnghiem`, `tomtatketquaxn`, `tomtatbenhan`) VALUES ('$mabn', '$ngaykham', '$toanthan', '$tuanhoan', '$hohap', '$tieuhoa', '$thantietnieusinhduc', '$thankinh', '$coxuongkhop', '$taimuihong', '$ranghammat', '$mat', '$noitiet', '$xetnghiem', '$ketqua', '$tomtat')";
mysqli_query($conn, $dbn)
?>
<script type="text/javascript">
		alert("ĐÃ THÊM BỆNH ÁN KHÁM BỆNH NGÀY <?php echo $ngaykham; ?> CỦA BỆNH NHÂN <?php echo $mabn; ?> THÀNH CÔNG");
		window.location="timthembenhan.php";
</script>
<?php
}

?>
<?php
if (isset($_POST["tim"])) {
	$tima = $_POST["bacsi"];
	$ngay = $_POST['ngaykham'];
	 $query="SELECT * FROM `khambenh` WHERE mabn = '$tima' AND ngay = '$ngay'";
     $results=mysqli_query($conn,$query);
     $num = mysqli_num_rows($results);
     if ($num == 0) {
     $ngay = $_POST['ngaykham'];
     $tima = $_POST["bacsi"];
     
?>
<form action="themkhambenh.php" method="post">
	<table>
		<tr>
			<td>MÃ BỆNH NHÂN</td>
			<td><input type="text" name="mabn" value="<?php echo $tima; ?>" readonly></td>
		</tr>
	
		<tr>
			<td>NGÀY KHÁM BỆNH</td>
			<td><input type="text" name="ngaykham" value="<?php echo $ngay; ?>" readonly></td>
		</tr>
	</table>
	<table>
		<tr>
			<td>1. KHÁM TOÀN THÂN</td>
		</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="toanthan"></textarea></td>
		</tr>
	</table>
	<div>2. KHÁM CÁC CƠ QUAN</div><br>
	<table>
		<tr>
			<td>TUẦN HOÀN</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tuanhoan"></textarea></td>
		</tr>
		<tr>
			<td>HÔ HẤP</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="hohap"></textarea></td>
		</tr>
		<tr>
			<td>TIÊU HÓA</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tieuhoa"></textarea></td>
		</tr>
		<tr>
			<td>THẬN - TIẾT NIỆU - SINH DỤC</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="than-tietnieu-sinhduc"></textarea></td>
		</tr>
		<tr>
			<td>THẦN KINH</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="thankinh"></textarea></td>
		</tr>
		<tr>
			<td>CƠ - XƯƠNG - KHỚP</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="co-xuong-khop"></textarea></td>
		</tr>
		<tr>
			<td>TAI - MŨI - HỌNG</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tai-mui-hong"></textarea></td>
		</tr>
		<tr>
			<td>RĂNG - HÀM - MẶT</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="rang-ham-mat"></textarea></td>
		</tr>
		<tr>
			<td>MẮT</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="mat"></textarea></td>
		</tr>
		<tr>
			<td>NỘI TIẾT - DINH DƯỠNG VÀ CÁC BỆNH LÍ KHÁC</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="noitiet"></textarea></td>
		</tr>
		</table>
		3. TÓM TẮT CÁC XÉT NGHIỆM<br>
		<table>
		<tr>
			<td>CÁC XÉT NGHIỆM CẬN LÂM SÀNG CẦN LÀM</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="xetnghiem"></textarea></td>
		</tr>
		<tr>
			<td>TÓM TẮT KẾT QUẢ XÉT NGHIỆM CẬN LÂM SÀNG</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="ketqua"></textarea></td>
		</tr>
	</table>
	4. TÓM TẮT BỆNH ÁN<br>
	<table>
		<tr>
			<td>TÓM TẮT BỆNH ÁN</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tomtat"></textarea></td>
		</tr>
		<tr>
			<td><input type="submit" name="them" value="THÊM KHÁM BỆNH"></td>
		</tr>
	</table>
</form>
<?php
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Này Đã Có Bệnh Án Trong Ngày Khám Này. Nếu Muốn Sửa Thì Nhấn OK Để Tiếp Tục.");
		window.location="timsuakhambenh.php";
</script>
<?php
}
}
}else{
	header("location:../loginbs.php");
}
?>
<a href="timthembenhan.php"><button>QUAY LẠI TRANG TÌM</button></a>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
</body>
</html>

