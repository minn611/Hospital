<?php
session_start();
?>
<?php
$level = $_SESSION['levelxn'];
if ($level == 'bacsixn') {
?>
<!DOCTYPE html>
<html>
<head>
	<title>TÌM THÊM KẾT QUẢ</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once("../bacsi/lib/connection.php");
?>
<form action="taikq.php" method="post">
<table>
	<tr>
		<td>CHỌN BỆNH NHÂN</td>
		<td>
			<select name="bacsi">
            <?php
            $query="select * from benhnhannoitru where trangthai = 'Đang Điều Trị'";
            $results=mysqli_query($conn,$query);
            while($data=mysqli_fetch_assoc($results)){
                echo "<option value='$data[mabn]'>$data[mabn] - $data[hotenbn]</option>";
                
            }
            ?>
        </select>
		</td>
		</tr>
		<tr>
		<td>NGÀY KHÁM BỆNH</td>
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
	header("location:../loginxn.php");
}
?>
</body>
</html>

