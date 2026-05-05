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
	<title>TÌM XEM KẾT QUẢ</title>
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
$maxn = $_POST['ngaybd'];
$ngay = $_POST['ngaykt'];
$sql = "select * from kqxetnghiem where mabn = '$mabn' and maxn = '$maxn' and ngayxn = '$ngay'";
$results=mysqli_query($conn,$sql);
$data=mysqli_fetch_assoc($results);
$num = mysqli_num_rows($results);

if ($num == 0) {
?>
<script type="text/javascript">
		alert("Bệnh Nhân Không Thực Hiện Xét Nghiệm Này.");
		window.location="xemkq.php";
</script>
<?php
}else{
if ($data['tenkq'] == '') {
?>
<script type="text/javascript">
		alert("Bệnh Nhân Chưa Có Kết Quả.");
		window.location="xemkq.php";
</script>
<?php
}else{
?>
<script type="text/javascript">
		alert("Đã Tìm Thấy Kết Quả Của Bệnh Nhân Này.");
		window.location="ketquaxn/<?php echo $data['tenkq'] ?>";
</script>
<?php	
}
}
}
?>
<form action="xemkq.php" method="post">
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
		</tr>
		<tr>
		<td>NGÀY THỰC HIỆN</td>
		<td><input type="date" name="ngaykt"></td>
		</tr>
		<tr>
			<td>XÉT NGHIỆM THỰC HIỆN</td>
			<td>
			<select name="ngaybd">
            <?php
            $query="select * from loaixn";
            $results=mysqli_query($conn,$query);
            while($data=mysqli_fetch_assoc($results)){
                echo "<option value='$data[maxn]'>$data[maxn] - $data[tenxn]</option>";
                
            }
            ?>
        </select>
		</td>
		<td><input type="submit" name="tim" value="TÌM"></td>
	</tr>
</table>
</form>
<?php
}else{
	header("location:../loginbs.php");
}
?>
</body>
</html>

