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
	<title>TÌM ĐƠN THUỐC BỆNH NHÂN</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once("../admin/lib/connection.php");

?>
<form action="xemdieutri.php" method="post">
<table border="1px" cellpadding="1px">
<tr>
		<td>Bệnh Chính</td>
		<td>Bệnh Kèm Theo</td>
		<td>Phân Biệt</td>
		<td>Hướng Điều Trị</td>
	</tr>
<?php
$mabn = $_SESSION['tdnbn'];
$sql = "SELECT * FROM `dieutri` WHERE mabn = '$mabn'";
$sqll = mysqli_query($conn, $sql);
$num = mysqli_num_rows($sqll);
if ($num > 0) {
while($data=mysqli_fetch_assoc($sqll)){

?>
	
	<tr>
		<td><?php echo $data['benhchinh']; ?></td>
		<td><?php echo $data['benhkemtheo']; ?></td>
		<td><?php echo $data['phanbiet']; ?></td>
		<td><?php echo $data['huongdieutri']; ?></td>
	</tr>
<?php
}
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Không Đơn Thuốc.");
		window.location="xemdieutri.php";
</script>
<?php
}


?>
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

