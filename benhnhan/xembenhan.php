<?php
session_start();
?>
<?php
$level = $_SESSION['levelbn'];
if ($level == 'benhnhan') {
?>
<!DOCTYPE html>
<html>
<head>
	<title>SỬA THÔNG TIN KHÁM BỆNH</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once("../admin/lib/connection.php");
?>
<?php
if (isset($_POST["tim"])) {
	$tima = $_SESSION["tdnbn"];
	$ngay = $_POST['ngaykham'];
	 $query="SELECT * FROM `khambenh` WHERE mabn = '$tima' AND ngay = '$ngay'";
     $results=mysqli_query($conn,$query);
     $num = mysqli_num_rows($results);
     if ($num > 0) {
     while($data=mysqli_fetch_assoc($results)){
     
?>
<form action="xembenhan.php" method="post">
	<table>
		<tr>
			<td>MÃ BỆNH NHÂN</td>
			<td><input type="text" name="mabn" value="<?php echo $data['mabn']; ?>" readonly></td>
		</tr>
	
		<tr>
			<td>NGÀY KHÁM BỆNH</td>
			<td><input type="text" name="ngaykham" value="<?php echo $data['ngay']; ?>" readonly></td>
		</tr>
	</table>
	<table>
		<tr>
			<td>1. KHÁM TOÀN THÂN</td>
		</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="toanthan" readonly><?php echo $data['khamtoanthan']; ?></textarea></td>
		</tr>
	</table>
	<div>2. KHÁM CÁC CƠ QUAN</div><br>
	<table>
		<tr>
			<td>TUẦN HOÀN</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tuanhoan" readonly><?php echo $data['tuanhoan']; ?></textarea></td>
		</tr>
		<tr>
			<td>HÔ HẤP</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="hohap" readonly><?php echo $data['hohap']; ?></textarea></td>
		</tr>
		<tr>
			<td>TIÊU HÓA</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tieuhoa" readonly><?php echo $data['tieuhoa']; ?></textarea></td>
		</tr>
		<tr>
			<td>THẬN - TIẾT NIỆU - SINH DỤC</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="than-tietnieu-sinhduc" readonly><?php echo $data['than-tietnieu-sinhduc']; ?></textarea></td>
		</tr>
		<tr>
			<td>THẦN KINH</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="thankinh" readonly><?php echo $data['thankinh']; ?></textarea></td>
		</tr>
		<tr>
			<td>CƠ - XƯƠNG - KHỚP</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="co-xuong-khop" readonly><?php echo $data['co-xuong-khop']; ?></textarea></td>
		</tr>
		<tr>
			<td>TAI - MŨI - HỌNG</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tai-mui-hong" readonly><?php echo $data['tai-mui-hong']; ?></textarea></td>
		</tr>
		<tr>
			<td>RĂNG - HÀM - MẶT</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="rang-ham-mat" readonly><?php echo $data['rang-ham-mat']; ?></textarea></td>
		</tr>
		<tr>
			<td>MẮT</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="mat" readonly><?php echo $data['mat']; ?></textarea></td>
		</tr>
		<tr>
			<td>NỘI TIẾT - DINH DƯỠNG VÀ CÁC BỆNH LÍ KHÁC</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="noitiet" readonly><?php echo $data['noitiet']; ?></textarea></td>
		</tr>
		</table>
		3. TÓM TẮT CÁC XÉT NGHIỆM<br>
		<table>
		<tr>
			<td>CÁC XÉT NGHIỆM CẬN LÂM SÀNG CẦN LÀM</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="xetnghiem" readonly><?php echo $data['xetnghiem']; ?></textarea></td>
		</tr>
		<tr>
			<td>TÓM TẮT KẾT QUẢ XÉT NGHIỆM CẬN LÂM SÀNG</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="ketqua" readonly><?php echo $data['tomtatketquaxn']; ?></textarea></td>
		</tr>
	</table>
	4. TÓM TẮT BỆNH ÁN<br>
	<table>
		<tr>
			<td>TÓM TẮT BỆNH ÁN</td>
			</tr>
		<tr>
			<td><textarea rows="5" cols="50" name="tomtat" readonly><?php echo $data['tomtatbenhan']; ?></textarea></td>
		</tr>
		
	</table>
</form>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
<a href="timxembenhan.php"><button>QUAY LẠI TRANG TÌM</button></a>
<?php
}
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Này Chưa Có Bệnh Án Trong Ngày Khám Này.");
		window.location="timxembenhan.php";
</script>
<?php
}
}

?>
<?php


}else{
   	header("location:../loginbn.php"); 
}
?>
</body>
</html>

