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
		window.location="loginxn.php";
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
		window.location="loginxn.php";
		</script>
		<?php
		exit();
	}else{
		$p=$_POST['txtpass'];
	}
	if($u && $p){
		
		//require("../includes/config.php");

		$query="select * from bacsixn where mabs='$u' and matkhaubs='$p'";
		$results = mysqli_query($conn,$query);
		if	($numrows = mysqli_num_rows($results) == 0){
			?>
		<script type="text/javascript">
		alert("Tên Truy cập Hoặc Mật Khẩu chưa chính Xác.Vui Lòng Nhập Lại!");
		window.location="loginxn.php";
		</script>
		<?php
		exit();
			
		}else{
			$data=mysqli_fetch_assoc($results);
			$_SESSION['tdnxn']=$data['mabs'];
			$_SESSION['levelxn']= "bacsixn";
			$_SESSION['mkxn']=$data['matkhaubs'];
			$_SESSION['tenxn']=$data['tenbs'];
			header("location:bacsixn/index.php");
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
    <title>Đăng Nhập Xét Nghiệm - Hệ Thống Nội Trú</title>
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
                <i class="fas fa-microscope fa-3x" style="color: #10b981;"></i>
            </div>
            <h1>Bác Sĩ Xét Nghiệm</h1>
            <p>Quản lý kết quả cận lâm sàng</p>
        </div>

        <form action="loginxn.php" method="post">
            <div class="mb-4">
                <label for="txtuser" class="form-label"><i class="fas fa-user me-2"></i>Mã Bác sĩ</label>
                <input type="text" class="form-control modern-input" id="txtuser" name="txtuser" placeholder="Nhập mã nhân viên (VD: BSXN0001)" required>
            </div>
            <div class="mb-4">
                <label for="txtpass" class="form-label"><i class="fas fa-lock me-2"></i>Mật khẩu</label>
                <input type="password" class="form-control modern-input" id="txtpass" name="txtpass" placeholder="Nhập mật khẩu" required>
            </div>
            
            <button type="submit" name="ok" class="btn btn-modern w-100" style="background-color: #10b981; border-color: #10b981; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);">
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