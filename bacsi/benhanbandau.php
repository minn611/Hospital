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
	<title>BỆNH ÁN BAN ĐẦU</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once("lib/connection.php");
?>
<form action="benhanbandau.php" method="post">
<table>
	<tr>
		<td>CHỌN BỆNH NHÂN</td>
		<td>
			<select name="bacsi">
            <?php
            $mabs =  $_SESSION['tdn'];
            $query="select * from benhnhannoitru where bacsiphutrach = '$mabs' and trangthai = 'Đang Điều Trị'";
            $results=mysqli_query($conn,$query);
            while($data=mysqli_fetch_assoc($results)){
                echo "<option value='$data[mabn]'>$data[mabn] - $data[hotenbn]</option>";
                
            }
            ?>
        </select>
		</td>
		<td><input type="submit" name="tim" value="TÌM"></td>
	</tr>
</table>
<?php
if (isset($_POST['sua'])) {
	$mabn = $_POST["mabn"];
	$lidot = $_POST["lidot"];
	$benhli = $_POST["benhli"];
	$tieusua = $_POST["tieusua"];
	$dacdiem = $_POST["dacdiem"];
	$tieusub = $_POST["tieusub"];
$bn = "UPDATE `lydovahoibenh` SET `lydovaovien`='$lidot',`quatrinhbenhly`='$benhli',`tieusubenhbanthan`='$tieusua',`dacdiem`='$dacdiem',`tieusubenhgiadinh`='$tieusub' WHERE mabn = '$mabn'";
$dfg = mysqli_query($conn, $bn);
?>
<script type="text/javascript">
		alert("Sửa Bệnh Án Ban Đầu Thành Công");
		window.location="benhanbandau.php";
</script>
<?php
}
?>
<?php
if (isset($_POST["tim"])) {
	$tima = $_POST["bacsi"];
	 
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
			<td>MÃ BỆNH NHÂN</td>
			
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
		<tr>
			<td></td>
			<td><input type="submit" name="sua" value="SỬA"></td>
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
}
}else{
	header("location:../loginbs.php");
}
?>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
</body>
</html>

