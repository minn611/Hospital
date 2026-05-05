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
<form action="dieutri.php" method="post">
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
	
$bn = "UPDATE `dieutri` SET `benhchinh`='$lidot',`benhkemtheo`='$benhli',`phanbiet`='$tieusua',`huongdieutri`='$dacdiem' WHERE mabn = '$mabn'";
$dfg = mysqli_query($conn, $bn);
?>
<script type="text/javascript">
		alert("Sửa Điều Trị Thành Công");
		window.location="dieutri.php";
</script>
<?php
}
?>
<?php
if (isset($_POST["tim"])) {
	$tima = $_POST["bacsi"];
	 
	 $query="select * from dieutri where mabn = '$tima'";
     $results=mysqli_query($conn,$query);
     $num = mysqli_num_rows($results);
     if ($num > 0) {
     while($data=mysqli_fetch_assoc($results)){
?>


</form>
<form action="dieutri.php" method="post">
	<table>
		<tr>
			<td>MÃ BỆNH NHÂN</td>
			
			<td><input type="text" name="mabn" value="<?php echo $data['mabn']; ?>" readonly></td>
		</tr>
		<tr>
			<td>BỆNH CHÍNH</td>
			
			<td><textarea rows="5" cols="50" name="lidot"> <?php echo $data['benhchinh']; ?> </textarea></td>
		</tr>
		<tr>
			<td>BỆNH KÈM THEO (NẾU CÓ)</td>
			
			<td><textarea rows="5" cols="50" name="benhli"> <?php echo $data['benhkemtheo']; ?> </textarea></td>
		</tr>
		<tr>
			<td>PHÂN BIỆT</td>
			
			<td><textarea rows="5" cols="50" name="tieusua"> <?php echo $data['phanbiet']; ?> </textarea></td>
		</tr>
		<tr>
			<td>HƯỚNG ĐIỀU TRỊ</td>
			
			<td><textarea rows="5" cols="50" name="dacdiem"> <?php echo $data['huongdieutri']; ?> </textarea></td>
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
		alert("Bệnh Nhân Không Có Điều Trị. Liên Hệ Quản Trị Để Xác Nhận.");
		window.location="dieutri.php";
</script>
<?php

}
}
}else{
	header("location:../loginbs.php");
}
?>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
</body>
</html>

