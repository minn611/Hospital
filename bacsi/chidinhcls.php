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
	<title>CHỈ ĐỊNH CLS</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
 <?php
require_once("lib/connection.php");
if (isset($_POST['them'])) {

$mabn = $_POST['bacsi'];
unset($_SESSION['mabnnn']);
$ngaybd = $_POST['ngaybd'];
$ngaykt = $_POST['ngaykt'];
$sdg = "SELECT * FROM `kqxetnghiem` WHERE mabn = '$mabn' AND maxn = '$ngaybd' AND ngayxn = '$ngaykt'";
$sdf = mysqli_query($conn, $sdg);
$num = mysqli_num_rows($sdf);
if ($num == 0) {
$sql = "INSERT INTO `kqxetnghiem` (`mabn`, `maxn`, `ngayxn`, `tenkq`) VALUES ('$mabn', '$ngaybd', '$ngaykt', '')";
$query = mysqli_query($conn, $sql);
$query="select * from loaixn";
$results=mysqli_query($conn,$query);
$data=mysqli_fetch_assoc($results);
$gia = $data['gia'];
$fgh = "SELECT * FROM `tien` WHERE mabn = '$mabn'";
$queryd = mysqli_query($conn, $fgh);
$datad=mysqli_fetch_assoc($queryd);
$tiendv = $datad['tiendv'];
$tienxn = $datad['tienxn'];
$tienxnmoi = $tienxn + $gia;
$tongmoi = $tienxnmoi + $tiendv;
$thn = "UPDATE `tien` SET `tienxn`='$tienxnmoi', `tongtien`='$tongmoi' WHERE mabn = '$mabn'";
$ert = mysqli_query($conn, $thn);
?>
<script type="text/javascript">
		alert("THÊM CHỈ ĐỊNH CLS CHO BỆNH NHÂN THÀNH CÔNG.");
		window.location="chidinhcls.php";
</script>
<?php
}else{
?>
<script type="text/javascript">
		alert("BỆNH NHÂN ĐÃ THỰC HIỆN XÉT NGHIỆM NÀY TRONG NGÀY RỒI.");
		window.location="chidinhcls.php";
</script>
<?php	
}
}
?>
<?php
if (isset($_POST['them1'])) {
$mabn = $_POST['bacsi'];
$ngaybd = $_POST['ngaybd'];
$ngaykt = $_POST['ngaykt'];
$sdg = "SELECT * FROM `kqxetnghiem` WHERE mabn = '$mabn' AND maxn = '$ngaybd' AND ngayxn = '$ngaykt'";
$sdf = mysqli_query($conn, $sdg);
$num = mysqli_num_rows($sdf);
if ($num == 0) {
$_SESSION['mabnnn'] = $_POST['bacsi']; 
$sql = "INSERT INTO `kqxetnghiem` (`mabn`, `maxn`, `ngayxn`, `tenkq`) VALUES ('$mabn', '$ngaybd', '$ngaykt', '')";
$query = mysqli_query($conn, $sql);
$query="select * from loaixn";
$results=mysqli_query($conn,$query);
$data=mysqli_fetch_assoc($results);
$gia = $data['gia'];
$fgh = "SELECT * FROM `tien` WHERE mabn = '$mabn'";
$queryd = mysqli_query($conn, $fgh);
$datad=mysqli_fetch_assoc($queryd);
$tiendv = $datad['tiendv'];
$tienxn = $datad['tienxn'];
$tienxnmoi = $tienxn + $gia;
$tongmoi = $tienxnmoi + $tiendv;
$thn = "UPDATE `tien` SET `tiencn`='$tienxnmoi', `tongtien`='$tongmoi' WHERE mabn = '$mabn'";
$ert = mysqli_query($conn, $thn);
?>
<script type="text/javascript">
		alert("THÊM CHỈ ĐỊNH CLS CHO BỆNH NHÂN THÀNH CÔNG.");
		window.location="chidinhcls.php";
</script>
<?php
}else{
?>
<script type="text/javascript">
		alert("BỆNH NHÂN ĐÃ THỰC HIỆN XÉT NGHIỆM NÀY TRONG NGÀY RỒI.");
		window.location="chidinhcls.php";
</script>
<?php	
}
}
?>
<form action="chidinhcls.php" method="post">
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
			<td>XÉT NGHIỆM CẦN THỰC HIỆN</td>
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
		</tr>
		<tr>
			<td>NGÀY THỰC HIỆN</td>
			<td><input type="date" name="ngaykt"></td>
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

