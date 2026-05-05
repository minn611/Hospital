<?php
session_start();
?>
<?php
require_once("admin/lib/connection.php");
if(isset($_POST['ok'])){
	if($_POST['txtuser'] == null){
		?>
		<script type="text/javascript">
		alert("Bạn Chưa Nhập Tên Tài Khoản.");
		window.location="loginlt.php";
		</script>
		<?php
		exit();

	}else{
		$u=$_POST['txtuser'];
	}
	if($_POST['txtpass'] == null){
		?>
		<script type="text/javascript">
		alert("Bạn Chưa Nhập Mật Khẩu.Vui lòng Nhập Mật Khẩu!");
		window.location="loginlt.php";
		</script>
		<?php
		exit();
	}else{
		$p=$_POST['txtpass'];
	}
	if($u && $p){
		
		//require("../includes/config.php");

		$query="select * from letan where malt='$u' and matkhault='$p'";
		$results = mysqli_query($conn,$query);
		if	($numrows = mysqli_num_rows($results) == 0){
			?>
		<script type="text/javascript">
		alert("Tên Truy cập Hoặc Mật Khẩu chưa chính Xác.Vui Lòng Nhập Lại!");
		window.location="loginlt.php";
		</script>
		<?php
		exit();
			
		}else{
			$data=mysqli_fetch_assoc($results);
			$_SESSION['tdnlt']=$data['malt'];
			$_SESSION['levellt']= "letan";
			$_SESSION['mklt']=$data['matkhault'];
			$_SESSION['tenlt']=$data['tenlt'];
			header("location:letan/thembenhnhan.php");
			exit();
		}

	}
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Nhập Lễ Tân - Hệ Thống Nội Trú</title>
    <!-- Bootstrap 5 for layout -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Premium CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="login-wrapper">
    <!-- Animated Background Shapes -->
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>

    <div class="glass-panel login-form-container">
        <div class="login-header">
            <div class="mb-3">
                <i class="fas fa-concierge-bell fa-3x" style="color: #f59e0b;"></i>
            </div>
            <h1>Đăng Nhập Lễ Tân</h1>
            <p>Tiếp đón và quản lý bệnh nhân</p>
        </div>

        <form action="loginlt.php" method="post">
            <div class="mb-4">
                <label for="txtuser" class="form-label"><i class="fas fa-user me-2"></i>Mã Lễ Tân</label>
                <input type="text" class="form-control modern-input" id="txtuser" name="txtuser" placeholder="Nhập mã nhân viên (VD: LT001)" required>
            </div>
            <div class="mb-4">
                <label for="txtpass" class="form-label"><i class="fas fa-lock me-2"></i>Mật khẩu</label>
                <input type="password" class="form-control modern-input" id="txtpass" name="txtpass" placeholder="Nhập mật khẩu" required>
            </div>
            
            <button type="submit" name="ok" class="btn btn-modern w-100" style="background-color: #f59e0b; border-color: #f59e0b; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);">
                Đăng Nhập <i class="fas fa-sign-in-alt ms-2"></i>
            </button>
        </form>

        <div class="login-footer">
            <a href="index.php" class="text-decoration-none text-muted small">
                <i class="fas fa-arrow-left me-1"></i> Quay lại trang chủ
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>