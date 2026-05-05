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
	<title>RA VIỆN</title>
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
if (isset($_POST['ra'])) {
$mabn = $_POST['bacsi'];
$ngay = $_POST['ngay'];
$ketqua = $_POST['ketqua'];
$loidan = $_POST['loidan'];
$sql = "SELECT * FROM `dieutri` WHERE mabn = '$mabn'";
$query = mysqli_query($conn, $sql);
$dataa=mysqli_fetch_assoc($query);
$benhchinh = $dataa['benhchinh'];
$benhkemtheo = $dataa['benhkemtheo'];
$phanbiet = $dataa['phanbiet'];
$benh = "Bệnh Chính: $benhchinh; Bệnh Kèm Theo: $benhkemtheo; Phân Biệt: $phanbiet";
$dieutri = $dataa['huongdieutri'];
$sdl = "SELECT * FROM `benhnhannoitru` WHERE mabn = '$mabn'";
$queryb = mysqli_query($conn, $sdl);
$datab=mysqli_fetch_assoc($queryb);
$ngaybatdau = $datab['ngaynhapvien'];
$ngay_bat_dau = $ngaybatdau;  
$ngay_ket_thuc = $ngay;  
$hieu_so = abs(strtotime($ngay_ket_thuc) - strtotime($ngay_bat_dau));  
$songay = floor($hieu_so / (60*60*24));  
$sqla = "INSERT INTO `xuatvien` (`mabn`, `ketquadieutri`, `ngayravien`, `songaydieutri`, `chuandoan`, `phuongphapdieutri`, `loidan`) VALUES ('$mabn', '$ketqua', '$ngay', '$songay', '$benh', '$dieutri', '$loidan')";
mysqli_query($conn, $sqla);
$sqlb = "UPDATE `benhnhannoitru` SET `trangthai`='Đã Xuất Viện' WHERE mabn = '$mabn'";
mysqli_query($conn, $sqlb);
$sqlf = "SELECT * FROM `vienphi` WHERE id = '1'";
$queryf = mysqli_query($conn, $sqlf);
$dataf=mysqli_fetch_assoc($queryf);
$tien = $dataf['giatien'];
$tiendva = $songay * $tien;
$fgh = "SELECT * FROM `tien` WHERE mabn = '$mabn'";
$queryd = mysqli_query($conn, $fgh);
$datad=mysqli_fetch_assoc($queryd);
$tiendv = $datad['tiendv'];
$tienxn = $datad['tienxn'];
$tiendvmoi = $tiendv + $tiendva;
$tongmoi = $tiendvmoi + $tienxn;
$thn = "UPDATE `tien` SET `tiendv`='$tiendvmoi', `tongtien`='$tongmoi' WHERE mabn = '$mabn'";
$ert = mysqli_query($conn, $thn);
?>
<script type="text/javascript">
		alert("BỆNH NHÂN ĐÃ RA VIỆN THÀNH CÔNG. NHẤN OK ĐỂ IN GIẤY RA VIỆN");
		window.location="timinravien.php";
</script>
<?php
}
?>
<form action="ravien.php" method="post">
<table>
	<tr>
		<td>Mã Bệnh Nhân</td>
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
		<td>Ngày Ra Viện</td>
		<td><input type="date" name="ngay"></td>
	</tr>
	<tr>
		<td>Kết Quả Điều Trị</td>
		<td><select id="ketqua" name="ketqua">
                    <option value="Khỏi">Khỏi</option>
                    <option value="Đỡ, Giảm">Đỡ, Giảm</option>
                    <option value="Không Thay Đổi">Không Thay Đổi</option>
                    <option value="Nặng Hơn">Nặng Hơn</option>
            </select></td>
	</tr>
	<tr>
		<td>Lời Dặn</td>
		<td><textarea rows="5" cols="50" name="loidan"></textarea></td>
	</tr>
	<tr>
		<td><input type="submit" name="ra" value="Ra Viện"></td>
	</tr>
</table>
</form>
</body>
</html>
<?php
}else{
	header("location:../loginbs.php");
}
?>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
</body>
</html>

