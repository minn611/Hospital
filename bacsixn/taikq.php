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
	<title>NHẬP KẾT QUẢ</title>
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php
require_once("../bacsi/lib/connection.php");
?>
<?php
// Ấn định  dung lượng file ảnh upload
define ("MAX_SIZE","100");
 
// hàm này đọc phần mở rộng của file. Nó được dùng để kiểm tra nếu
// file này có phải là file hình hay không .
function getExtension($str) {
$i = strrpos($str,".");
if (!$i) { return ""; }
$l = strlen($str) - $i;
$ext = substr($str,$i+1,$l);
return $ext;
}
 
//This variable is used as a flag. The value is initialized with 0 (meaning no
// error  found)
//and it will be changed to 1 if an errro occures.
//If the error occures the file will not be uploaded.
$errors=0;
//checks if the form has been submitted
if(isset($_POST['them']))
{
// lấy tên file upload
$image=$_FILES['image']['name'];
// Nếu nó không rỗng
if ($image)
{
// Lấy tên gốc của file
$filename = stripslashes($_FILES['image']['name']);
//Lấy phần mở rộng của file
$extension = getExtension($filename);
$extension = strtolower($extension);
// Nếu nó không phải là file hình thì sẽ thông báo lỗi
if (($extension != "jpg") && ($extension != "jpeg") && ($extension !=
"png") && ($extension != "gif"))
{
// xuất lỗi ra màn hình
echo '<h1>Đây không phải là file hình!</h1>';
$errors=1;
}
else
{
//Lấy dung lượng của file upload
$size=filesize($_FILES['image']['tmp_name']);
if ($size > MAX_SIZE*1024)
{
echo '<h1>Vượt quá dung lượng cho phép!</h1>';
$errors=1;
}

// đặt tên mới cho file hình up lên
$image_name=time().'.'.$extension;
// gán thêm cho file này đường dẫn
$newname="ketquaxn/".$image_name;
// kiểm tra xem file hình này đã upload lên trước đó chưa
$copied = copy($_FILES['image']['tmp_name'], $newname);
if (!$copied)
{
?>
<script type="text/javascript">
		alert("Tải kết quả cho bệnh nhân thất bại.");
		window.location="timketqua.php";
</script>
<?php
$errors=1;
}}}}
 
if(isset($_POST['them']) && !$errors)
{
$mabn = $_POST['mabn'];
$maxn = $_POST['maxn'];
$ngay = $_POST['ngay'];
$sql = "UPDATE `kqxetnghiem` SET `tenkq`='$image_name' WHERE mabn = '$mabn' AND maxn = '$maxn' AND ngayxn = '$ngay'";
$query = mysqli_query($conn, $sql);
?>
<script type="text/javascript">
		alert("Tải kết quả cho bệnh nhân thành công.");
		window.location="timketqua.php";
</script>
<?php
}
 
?>
<?php
if (isset($_POST['tim'])) {
require_once("../bacsi/lib/connection.php");
$mabna = $_POST['bacsi'];
$maxna = $_POST['ngaybd'];
$ngaya = $_POST['ngaykt'];
$sdf = "select * from kqxetnghiem where mabn = '$mabna' and maxn = '$maxna' and ngayxn = '$ngaya'";
$bnm = mysqli_query($conn, $sdf);
$num = mysqli_num_rows($bnm);
if ($num > 0) {
?>
<form action="taikq.php" method="post" enctype="multipart/form-data">
<table>
    <tr>
	<td>Mã Bệnh Nhân</td>
	<td><input type="text" name="mabn" value="<?php echo $_POST['bacsi']; ?>" readonly></td>
</tr>
<tr>
	<td>Mã Xét Nghiệm</td>
	<td><input type="text" name="maxn" value="<?php echo $_POST['ngaybd']; ?>" readonly></td>
</tr>
<tr>
	<td>Ngày Thực Hiện</td>
	<td><input type="text" name="ngay" value="<?php echo $_POST['ngaykt']; ?>" readonly></td>
</tr>
<tr><td><input type="file" name="image"></td></tr>
<tr><td><input name="them" type="submit" value="THÊM KẾT QUẢ">
</table>
</form>
<?php
}else{
?>
<script type="text/javascript">
		alert("Bệnh Nhân Không Thực Hiện Xét Nghiệm Này.");
		window.location="timketqua.php";
</script>
<?php
}
}

?>
<?php
}else{
	header("location:../loginxn.php");
}
?>
</body>
</html>

