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
	<title>BỆNH ÁN BAN ĐẦU</title>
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

	$tima = $_SESSION["tdnbn"];
	 
	 $query="select * from lydovahoibenh where mabn = '$tima'";
     $results=mysqli_query($conn,$query);
     $num = mysqli_num_rows($results);
     if ($num > 0) {
     if ($num > 0) {
     while($data=mysqli_fetch_assoc($results)){
?>


</form>
<form action="benhanbandau.php" method="post">
	<table>
		<tr>
			<td>MÃ BỆNH NHÂN/td>
			
			<td><input type="text" name="mabn" value="<?php echo $data['mabn']; ?>" readonly></td>
		</tr>
		<tr>
			<td>LÝ DO VÀO VIỆN</td>
			
			<td><textarea rows="5" cols="50" name="lidot"> <?php echo $data['lydovaovien']; ?> </textarea></td>
		</tr>
		<tr>
			<td>QUÁ TRÌNH BỆNH LÍ</td>
			
			<td><textarea rows="5" cols="50" name="benhli"> <?php echo $data['quatrinhbenhly']; ?> </textarea></td>
		</tr>
		<tr>
			<td>TIỀN SỬ BỆNH(BẢN THÂN)</td>
			
			<td><textarea rows="5" cols="50" name="tieusua"> <?php echo $data['tieusubenhbanthan']; ?> </textarea></td>
		</tr>
		<tr>
			<td>ĐẶC ĐIỂM LIÊN QUAN BỆNH</td>
			
			<td><textarea rows="5" cols="50" name="dacdiem"> <?php echo $data['dacdiem']; ?> </textarea></td>
		</tr>
		<tr>
			<td>TIỀN SỬ BỆNH(GIA ĐÌNH)</td>
			
			<td><textarea rows="5" cols="50" name="tieusub"> <?php echo $data['tieusubenhgiadinh']; ?> </textarea></td>
		</tr>
		
	</table>
</form>
<?php
}
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Không Có Bệnh Án Ban Đầu. Liên Hệ Quản Trị Để Xác Nhận.");
		window.location="benhanbandau.php";
</script>
<?php
}
}

}else{
	header("location:../loginbn.php");
}
?>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
</body>
</html>

