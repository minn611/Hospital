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
<form action="xemchiso.php" method="post">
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
		<td><input type="date" name="ngay"></td>
		<td><input type="submit" name="tim" value="TÌM"></td>
	</tr>
</table>
<?php
if (isset($_POST["tim"])) {
	$tima = $_POST["bacsi"];
	 $ngay = $_POST["ngay"];
	 $query="select * from chiso where mabn = '$tima' AND ngay = '$ngay'";
     $results=mysqli_query($conn,$query);
     $num = mysqli_num_rows($results);
     
     if ($num > 0) {
     while($data=mysqli_fetch_assoc($results)){
?>


</form>

	<table border="1px" cellpadding="5px">
		<tr>
			<td>MÃ BỆNH NHÂN</td>
			<td><?php echo $data['mabn']; ?></td>
		</tr>
		<tr>
			<td>NGÀY</td>
			<td><?php echo $data['ngay']; ?></td>
		</tr>
		<tr>
			<td>MẠCH</td>
			<td><?php echo $data['mach']; ?> lần/phút</td>
		</tr>
		<tr>
			<td>NHIỆT ĐỘ</td>
			<td><?php echo $data['nhietdo']; ?> °C</td>
		</tr>
		<tr>
			<td>Huyết Áp</td>
			<td><?php echo $data['huyetap']; ?> mmHg</td>
		</tr>
		<tr>
			<td>NHỊP THỞ</td>
			<td><?php echo $data['nhiptho']; ?> lần/phút</td>
		</tr>
		<tr>
			<td>CÂN NẶNG</td>
			<td><?php echo $data['cannang']; ?> kg</td>
		</tr>
		<tr>
			<td>CHIỀU CAO</td>
			<td><?php echo $data['chieucao']; ?> m</td>
		</tr>
		
	</table>

<?php
}
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Không Có Chỉ Số Trong Ngày Này.");
		window.location="xemchiso.php";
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

