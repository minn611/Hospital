<?php
session_start();
?>
<?php
$level = $_SESSION['levelyt'];
if ($level == 'yta') {
?>
<?php
$ten = $_SESSION['tenyt'];
$ma = $_SESSION['tdnyt'];
echo "XIN CHÀO Y TÁ $ten - $ma";
?>
<!DOCTYPE html>
<html>
<head>
	<title>THÊM CHỈ SỐ - TÌM</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<a href="logout.php"><button>ĐĂNG XUẤT</button></a>
    <?php
require_once("../admin/lib/connection.php");
?>
<form action="themchiso.php" method="post">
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
		<td><input type="date" name="ngaykham"></td>
		<td><input type="submit" name="tim" value="TÌM"></td>
	</tr>
</table>
</form>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
<?php
}else{
	header("location:../loginyt.php");
}
?>
</body>
</html>

