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
	<title>TÌM IN GIẤY RA VIỆN</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
require_once("lib/connection.php");
?>
<form action="inravien.php" method="post">
	<table>
		<tr>
			<td>CHỌN BỆNH NHÂN CẦN IN</td>
			<td>
			<select name="bacsi">
            <?php
            $mabs =  $_SESSION['tdn'];
            $query="select * from benhnhannoitru where bacsiphutrach = '$mabs' and trangthai = 'Đã Xuất Viện'";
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
</form>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
<?php
}else{
	header("location:../loginbs.php");
}
?>
</body>
</html>

