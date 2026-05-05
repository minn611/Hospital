<?php
session_start();
?>
<?php
require_once("admin/lib/connection.php");
if(isset($_POST['ok'])){
    if($_POST['txtuser'] == null){
        ?>
        <script type="text/javascript">
        alert("Bạn chưa nhập tên tài khoản.");
        window.location="loginbs.php";
        </script>
        <?php
        exit();

    }else{
        $u = $_POST['txtuser'];
    }
    if($_POST['txtpass'] == null){
        ?>
        <script type="text/javascript">
        alert("Bạn chưa nhập mật khẩu. Vui lòng nhập mật khẩu!");
        window.location="loginbs.php";
        </script>
        <?php
        exit();
    }else{
        $p = $_POST['txtpass'];
    }
    if($u && $p){

        $query = "SELECT * FROM bacsi WHERE mabs='$u' AND matkhaubs='$p'";
        $results = mysqli_query($conn, $query);
        if(mysqli_num_rows($results) == 0){
            ?>
            <script type="text/javascript">
            alert("Tên đăng nhập hoặc mật khẩu chưa chính xác. Vui lòng nhập lại!");
            window.location="loginbs.php";
            </script>
            <?php
            exit();
        }else{
            $data = mysqli_fetch_assoc($results);
            $_SESSION['tdn'] = $data['mabs'];
            $_SESSION['level'] = "bacsi";
            $_SESSION['mk'] = $data['matkhaubs'];
            $_SESSION['ten'] = $data['tenbs'];
            header("location:bacsi/index.php");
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
    <title>Đăng Nhập Bác Sĩ - Hệ Thống Nội Trú</title>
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
                <i class="fas fa-user-md fa-3x text-primary"></i>
            </div>
            <h1>Đăng Nhập Bác Sĩ</h1>
            <p>Dành riêng cho Bác sĩ điều trị</p>
        </div>

        <form action="loginbs.php" method="post">
            <div class="mb-4">
                <label for="txtuser" class="form-label"><i class="fas fa-user me-2"></i>Mã bác sĩ</label>
                <input type="text" class="form-control modern-input" id="txtuser" name="txtuser" placeholder="Nhập mã bác sĩ (VD: BS001)" required>
            </div>
            <div class="mb-4">
                <label for="txtpass" class="form-label"><i class="fas fa-lock me-2"></i>Mật khẩu</label>
                <input type="password" class="form-control modern-input" id="txtpass" name="txtpass" placeholder="Nhập mật khẩu" required>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label text-muted small" for="rememberMe">Nhớ tài khoản</label>
                </div>
                <a href="#" class="text-decoration-none small">Quên mật khẩu?</a>
            </div>

            <button type="submit" name="ok" class="btn btn-modern w-100">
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
