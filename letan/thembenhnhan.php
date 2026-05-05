<?php
session_start();
?>
<?php
$level = $_SESSION['levellt'];
if ($level == 'letan') {
?>
<?php
$ten = $_SESSION['tenlt'];
$ma = $_SESSION['tdnlt'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
	<title>THÊM BỆNH NHÂN NỘI TRÚ</title>
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <div class="text-center mb-4 mt-3">
            <i class="fas fa-concierge-bell fa-3x mb-3" style="color: #f59e0b;"></i>
            <h5 class="fw-bold">Lễ Tân</h5>
            <p class="text-muted small"><?php echo $ten; ?> <br> (<?php echo $ma; ?>)</p>
        </div>
        
        <div class="d-flex flex-column gap-2 mt-2">
            <a href="thembenhnhan.php" class="btn btn-modern w-100 text-start" style="background-color: #f59e0b; border-color: #f59e0b;"><i class="fas fa-user-plus me-2"></i> Thêm Bệnh Nhân</a>
        </div>
        
        <div class="mt-auto">
            <a href="logout.php" class="btn btn-secondary w-100"><i class="fas fa-sign-out-alt me-2"></i> Đăng Xuất</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-main position-relative" style="z-index: 1;">
        <div class="bg-shape bg-shape-1" style="opacity: 0.5;"></div>
        <div class="bg-shape bg-shape-2" style="opacity: 0.5;"></div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Tiếp Đón Bệnh Nhân Nội Trú</h2>
            <div class="text-muted"><i class="fas fa-calendar-alt me-2"></i> <?php echo date('d/m/Y'); ?></div>
        </div>
        
        <div class="glass-panel p-4 mb-4">
 <?php
require_once("../bacsi/lib/connection.php");

if (isset($_POST["them"])) {
$mabn = $_POST["mabn"];
$tenbn = $_POST["ten"];
$ngaysinhbn = $_POST["ngaysinh"];
$gioitinhbn = $_POST["gioitinh"];
$nghenghiepbn = $_POST["nghenghiep"];
$dantocbn = $_POST["dantoc"];
$sonha = $_POST["sonha"];
$thon = $_POST["thon"];
$xa = $_POST["xa"];
$huyen = $_POST["huyen"];
$tinh = $_POST["tinh"];
$diachibn = "$sonha, $thon, $xa, $huyen, $tinh";
$noilamviecbn = $_POST["noilamviec"];
$doituongbn = $_POST["doituong"];
$sobhyt = $_POST["soBHYT"];
$hanbhyt = $_POST["thoihanBHYT"];
$khacdoituong = $_POST["khac"];
$tennhbn = $_POST["tennguoinha"];
$sdtnhbn = $_POST["sdtnguoinha"];
$sonhanh = $_POST["sonhanguoinha"];
$thonnh = $_POST["thonnguoinha"];
$xanh = $_POST["xanguoinha"];
$huyennh = $_POST["huyennguoinha"];
$tinhnh = $_POST["tinhnguoinha"];
$diachinh = "$sonhanh, $thonnh, $xanh, $huyennh, $tinhnh";
$bspt = $_POST["bacsi"];
$ngay = date('Y/m/d');
$sql1="INSERT INTO `benhnhannoitru` (`mabn`, `matkhau`, `hotenbn`, `ngaysinhbn`, `nghenghiepbn`, `dantocbn`, `diachibn`, `noilamviecbn`, `doituongbn`, `sothebhyt`, `thoihanthebhyt`, `doituongkhac`, `tennguoinha`, `sdtnguoinha`, `diachinguoinha`, `gioitinh`, `bacsiphutrach`, `trangthai`, `ngaynhapvien`) VALUES ('$mabn', '$mabn', '$tenbn', '$ngaysinhbn', '$nghenghiepbn', '$dantocbn', '$diachibn', '$noilamviecbn', '$doituongbn', '$sobhyt', '$hanbhyt', '$khacdoituong', '$tennhbn', '$sdtnhbn', '$diachinh ', '$gioitinhbn', '$bspt', 'Đang Điều Trị', '$ngay');";
$kt1=mysqli_query($conn, $sql1);
$sqlbn = "INSERT INTO `lydovahoibenh` (`mabn`, `lydovaovien`, `quatrinhbenhly`, `tieusubenhbanthan`, `dacdiem`, `tieusubenhgiadinh`) VALUES ('$mabn', '', '', '', '', '')";
$query=mysqli_query($conn,$sqlbn);
$sqlba = "INSERT INTO `dieutri` (`mabn`, `benhchinh`, `benhkemtheo`, `phanbiet`, `huongdieutri`) VALUES ('$mabn', '', '', '', '')";
$queray=mysqli_query($conn,$sqlba);
$sqo = "INSERT INTO `tien` (`mabn`, `tiendv`, `tienxn`, `tongtien`, `trangthai`, `ngaythanhtoan`) VALUES ('$mabn', '0', '0', '0', 'Chưa Thanh Toán', '')";
$queryo=mysqli_query($conn,$sqo);
?>
<script type="text/javascript">
alert("Đăng Kí Bệnh Nhân Nội Trú Thành Công. Tên Đăng Nhập BN:<?php echo ($mabn) ?>; Mật Khẩu: <?php echo ($mabn) ?> ");
window.location="thembenhnhan.php";
</script>
<?php
}
?>    
<form action="thembenhnhan.php" method="post">
	<table>
		<tr>
			<td>Mã Số bệnh nhân</td>
			<td><input type="text" name="mabn" value="BN0000<?php $sql = "SELECT * FROM `benhnhannoitru`";
															$query = mysqli_query($conn, $sql);
															$num = mysqli_num_rows($query);
															$MSBN = $num + 1;echo "$MSBN"; ?>" readonly></td>
		</tr>
		<tr>
			<td>Họ và tên bệnh nhân</td>
			<td><input type="text" name="ten"></td>
		</tr>
		<tr>
			<td>Ngày Sinh</td>
			<td><input type="date" name="ngaysinh"></td>
		</tr>
		<tr>
			<td>Giới tính</td>
			<td><select id="gioitinh" name="gioitinh">
                    <option value="Nam">Nam</option>
                    <option value="Nữ">Nữ</option>
            </select></td>
		</tr>
		<tr>
			<td>Nghề Nghiệp</td>
			<td><input type="text" name="nghenghiep"></td>
		</tr>
		<tr>
			<td>Dân Tộc</td>
			<td><input type="text" name="dantoc"></td>
		</tr>
		<tr>
			<td>Địa Chỉ:</td>
			<td>Số Nhà:<input type="text" name="sonha"></td>
			<td>Thôn, Phố:<input type="text" name="thon"></td>
			<td>Xã, phường:<input type="text" name="xa"></td>
			<td>Huyện, Quận, Thị Xã:<input type="text" name="huyen"></td>
			<td>Tỉnh, Thành Phố:<input type="text" name="tinh"></td>
		</tr>
		<tr>
			<td>Nơi Làm Việc</td>
			<td><input type="text" name="noilamviec"></td>
		</tr>
		<tr>
			<td>Đối Tượng</td>
			<td><select id="doituong" name="doituong">
                    <option value="BHYT">BHYT</option>
                    <option value="Thu phí">Thu Phí</option>
                    <option value="Miễn">Miễn</option>
                    <option value="Khác">Khác</option>
            </select></td>
            <tr>
			<td>Số Thẻ BHYT</td>
			<td><input type="text" name="soBHYT"></td>
			</tr>
			<tr>
			<td>Thời Hạn Thẻ BHYT</td>
			<td><input type="text" name="thoihanBHYT"></td>
			</tr>
			<td>Đối Tượng Khác (Nếu có): </td>
            <td><input type="text" name="khac"></td>
		</tr>
		</tr>
			<td>Họ Tên Người Nhà: </td>
            <td><input type="text" name="tennguoinha"></td>
		</tr>
		</tr>
			<td>SĐT Người Nhà: </td>
            <td><input type="text" name="sdtnguoinha"></td>
		</tr>
		<tr>
			<td>Địa Chỉ Người Nhà:</td>
			<td>Số Nhà:<input type="text" name="sonhanguoinha"></td>
			<td>Thôn, Phố:<input type="text" name="thonnguoinha"></td>
			<td>Xã, phường:<input type="text" name="xanguoinha"></td>
			<td>Huyện, Quận, Thị Xã:<input type="text" name="huyennguoinha"></td>
			<td>Tỉnh, Thành Phố:<input type="text" name="tinhnguoinha"></td>
		</tr>
		</tr>
			<td>Bác Sĩ Phụ Trách: </td>
            <td><select name="bacsi">
            <?php
            $query="select * from bacsi";
            $results=mysqli_query($conn,$query);
            while($data=mysqli_fetch_assoc($results)){
                echo "<option value='$data[mabs]'>$data[mabs] - $data[tenbs]</option>";
                
            }
            ?>
        </select></td>
		</tr>
		</tr>
			<td></td>
            <td><input type="submit" name="them" value="Thêm Bệnh Nhân"></td>
		</tr>
            
	</table>
</form>
        </div> <!-- End glass-panel -->
    </div> <!-- End dashboard-main -->
</div> <!-- End dashboard-wrapper -->

<?php
}else{
   	header("location:../loginlt.php"); 
}
?>
</body>
</html>