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
	<title>XEM BỆNH ÁN - TÌM</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php
require_once("../admin/lib/connection.php");
?>
<form action="xembenhan.php" method="post">
<table>
	<tr>
		<td>CHỌN NGÀY KHÁM</td>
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
   	header("location:../loginbn.php"); 
}
?>
</body>
</html>

