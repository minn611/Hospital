<?php
session_start();
?>
<?php
$level = $_SESSION['levelbn'];
if ($level == 'benhnhan') {
?>
<?php
$ten = $_SESSION['tenbn'];
$ma = $_SESSION['tdnbn'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bệnh Nhân</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <div class="text-center mb-4 mt-3">
            <i class="fas fa-procedures fa-3x mb-3" style="color: #8b5cf6;"></i>
            <h5 class="fw-bold">Bệnh Nhân</h5>
            <p class="text-muted small"><?php echo $ten; ?> <br> (<?php echo $ma; ?>)</p>
        </div>
        
        <div class="d-flex flex-column gap-2 mt-2">
            <a href="index.php" class="btn btn-modern w-100 text-start" style="background-color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-home me-2"></i> Trang chủ</a>
            <a href="timxembenhan.php" class="btn btn-modern-outline w-100 text-start" style="color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-file-medical me-2"></i> Xem Bệnh Án</a>
            <a href="xemchiso.php" class="btn btn-modern-outline w-100 text-start" style="color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-heartbeat me-2"></i> Xem Chỉ Số</a>
            <a href="xemthongtinbenhnhan.php" class="btn btn-modern-outline w-100 text-start" style="color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-user me-2"></i> Thông Tin Cá Nhân</a>
            <a href="benhanbandau.php" class="btn btn-modern-outline w-100 text-start" style="color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-notes-medical me-2"></i> Bệnh Án Ban Đầu</a>
            <a href="xemdieutri.php" class="btn btn-modern-outline w-100 text-start" style="color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-stethoscope me-2"></i> Điều Trị & Kết Luận</a>
            <a href="xemdonthuoc.php" class="btn btn-modern-outline w-100 text-start" style="color: #8b5cf6; border-color: #8b5cf6;"><i class="fas fa-pills me-2"></i> Xem Đơn Thuốc</a>
        </div>
        
        <div class="mt-auto">
            <a href="logout.php" class="btn btn-secondary w-100"><i class="fas fa-sign-out-alt me-2"></i> Đăng Xuất</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="dashboard-main position-relative" style="z-index: 1;">
        <!-- Background shapes for interior -->
        <div class="bg-shape bg-shape-1" style="opacity: 0.5;"></div>
        <div class="bg-shape bg-shape-2" style="opacity: 0.5;"></div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Tổng Quan</h2>
            <div class="text-muted"><i class="fas fa-calendar-alt me-2"></i> <?php echo date('d/m/Y'); ?></div>
        </div>

        <div class="glass-panel p-4 mb-4">
            <h4>Xin chào, <span style="color: #8b5cf6;"><?php echo htmlspecialchars($ten); ?></span>!</h4>
            <p class="text-muted">Chào mừng bạn đến với hệ thống theo dõi sức khỏe nội trú. Bạn có thể sử dụng menu bên trái để tra cứu các thông tin y tế của mình.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-notes-medical fa-3x mb-3 text-primary"></i>
                    <h5>Hồ sơ bệnh án</h5>
                    <a href="timxembenhan.php" class="btn btn-sm btn-outline-primary mt-2">Xem ngay</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-heartbeat fa-3x mb-3 text-danger"></i>
                    <h5>Chỉ số sức khỏe</h5>
                    <a href="xemchiso.php" class="btn btn-sm btn-outline-danger mt-2">Xem ngay</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-pills fa-3x mb-3 text-success"></i>
                    <h5>Đơn thuốc</h5>
                    <a href="xemdonthuoc.php" class="btn btn-sm btn-outline-success mt-2">Xem ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
}else{
	header("location:../loginbn.php");
}
?>
</body>
</html>