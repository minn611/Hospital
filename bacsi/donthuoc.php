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
	<title>TÌM ĐƠN THUỐC BỆNH NHÂN</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
 <?php
require_once("lib/connection.php");
if (isset($_POST['them'])) {
unset($_SESSION['mabnnn']);
$mabn = $_POST['bacsi'];
$ngaybd = $_POST['ngaybd'];
$ngaykt = $_POST['ngaykt'];
$ten = $_POST['ten'];
$hd = $_POST['hd'];
$sql = "INSERT INTO `donthuoc` (`mabn`, `ngaybatdau`, `ngayketthuc`, `donthuoc`, `cachdung`) VALUES ('$mabn', '$ngaybd', '$ngaykt', '$ten', '$hd')";
$query = mysqli_query($conn, $sql)
?>
<script type="text/javascript">
		alert("THÊM THUỐC CHO BỆNH NHÂN THÀNH CÔNG.");
		window.location="donthuoc.php";
</script>
<?php
}
?>
<?php
if (isset($_POST['them1'])) {
$_SESSION['mabnnn'] = $_POST['bacsi']; 
$mabn = $_POST['bacsi'];
$ngaybd = $_POST['ngaybd'];
$ngaykt = $_POST['ngaykt'];
$ten = $_POST['ten'];
$hd = $_POST['hd'];
$sql = "INSERT INTO `donthuoc` (`mabn`, `ngaybatdau`, `ngayketthuc`, `donthuoc`, `cachdung`) VALUES ('$mabn', '$ngaybd', '$ngaykt', '$ten', '$hd')";
$query = mysqli_query($conn, $sql)
?>
<script type="text/javascript">
		alert("THÊM THUỐC CHO BỆNH NHÂN THÀNH CÔNG.");
		window.location="donthuoc.php";
</script>
<?php
}
?>
<form action="donthuoc.php" method="post">
<table>
	<tr>
		<td>MÃ BỆNH NHÂN</td>
		<td>
			
            <?php
            if ($_SESSION['mabnnn'] == "") {
            ?>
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
            <?php
        }else{
            ?>
        	<input type="text" name="bacsi" value="<?php echo $_SESSION['mabnnn'];?>" readonly>
        	<?php
        }
            ?>
        

		</td>
		</tr>
		
		<tr>
			<td>NGÀY BẮT ĐẦU SỬ DỤNG</td>
			<td><input type="date" name="ngaybd"></td>
		</tr>
		<tr>
			<td>NGÀY KẾT THÚC SỬ DỤNG</td>
			<td><input type="date" name="ngaykt"></td>
		</tr>
		<tr>
			<td>TÊN THUỐC</td>
			<td><input type="text" name="ten"></td>
		</tr>
		<tr>
			<td>HƯỚNG DẪN SỬ DỤNG THUỐC</td>
			<td><input type="text" name="hd"></td>
		</tr>
		<tr>
			<td><input type="submit" name="them" value="THÊM"></td>
			<td><input type="submit" name="them1" value="LƯU VÀ THÊM TIẾP"></td>
		</tr>
	</table>
</form>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
<?php
}else{
	header("location:../loginbs.php");
}
?>
</body>
</html>

