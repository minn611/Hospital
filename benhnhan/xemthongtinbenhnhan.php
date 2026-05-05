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
	<title>XEM THÔNG TIN BỆNH NHÂN</title>
	<meta charset="utf-8">
<!-- Injected Global Styles -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
 <div style="color: red; font-size: 30px">THÔNG TIN BỆNH NHÂN</div> 
 <div style="height: 30px;"></div> 
 <?php
require_once("../bacsi/lib/connection.php");
$ma = $_SESSION['tdnbn'];

?>


	<table>
	<tr>
			<td>Mã Số bệnh nhân</td>
			<td><?php echo $ma; ?></td>
		</tr>
		<tr>
			<td>Họ và tên bệnh nhân</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['hotenbn'];} ?></td>
		<tr>
			<td>Ngày Sinh</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['ngaysinhbn'];} ?></td>
		</tr>
		<tr>
			<td>Giới tính</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['gioitinh'];} ?></td>
		</tr>
		<tr>
			<td>Nghề Nghiệp</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['nghenghiepbn'];} ?></td>
		</tr>
		<tr>
			<td>Dân Tộc</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['dantocbn'];} ?></td>
		</tr>
		<tr>
			<td>Địa Chỉ:</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['diachibn'];} ?></td>
			
		</tr>
		<tr>
			<td>Nơi Làm Việc</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['noilamviecbn'];} ?></td>
		</tr>
		<tr>
			<td>Đối Tượng</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['doituongbn'];} ?></td>
            <tr>
			<td>Số Thẻ BHYT</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['sothebhyt'];} ?></td>
			</tr>
			<tr>
			<td>Thời Hạn Thẻ BHYT</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['thoihanthebhyt'];} ?></td>
			</tr>
			<td>Đối Tượng Khác (Nếu có): </td>
            <td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['doituongkhac'];} ?></td>
		</tr>
		</tr>
			<td>Họ Tên Người Nhà: </td>
            <td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['tennguoinha'];} ?></td>
		</tr>
		</tr>
			<td>SĐT Người Nhà: </td>
            <td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['sdtnguoinha'];} ?></td>
		</tr>
		<tr>
			<td>Địa Chỉ Người Nhà:</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['diachinguoinha'];} ?></td>
			
		</tr>
		</tr>
			<td>Bác Sĩ Phụ Trách: </td>
            <td><?php 
            $query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
            $bs = $data['bacsiphutrach'];
            $querya="select * from bacsi where mabs = '$bs'";
     		$resultsa=mysqli_query($conn,$querya);
     		while($data=mysqli_fetch_assoc($resultsa)){
     			echo $data['tenbs'];}}
             ?></td>
		</tr>
		<tr>
			<td>Ngày Nhập Viện:</td>
			<td><?php 
			$query="select * from benhnhannoitru where mabn = '$ma'";
     		$results=mysqli_query($conn,$query);
     		while($data=mysqli_fetch_assoc($results)){
			echo $data['ngaynhapvien'];} ?></td>
			
		</tr>
            
	</table>
<a href="index.php"><button>QUAY LẠI TRANG CHỦ</button></a>
<?php


}else{
   	header("location:../loginbn.php"); 
}
?>
</body>
</html>

