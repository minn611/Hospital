<?php
session_start();
?>
<?php
$level = $_SESSION['level'];
if ($level == 'bacsi') {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bác Sĩ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <div class="text-center mb-4 mt-3">
            <i class="fas fa-user-md fa-3x mb-3 text-primary"></i>
            <h5 class="fw-bold">Bác Sĩ</h5>
            <p class="text-muted small"><?php echo $_SESSION['ten']; ?> <br> (<?php echo $_SESSION['tdn']; ?>)</p>
        </div>
        
        <div class="d-flex flex-column gap-2 mt-2">
            <a href="index.php" class="btn btn-modern w-100 text-start"><i class="fas fa-home me-2"></i> Trang chủ</a>
            <a href="benhanbandau.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-file-medical-alt me-2"></i> Bệnh Án Ban Đầu</a>
            <a href="timthembenhan.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-plus-circle me-2"></i> Thêm Khám Bệnh</a>
            <a href="timsuakhambenh.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-edit me-2"></i> Sửa Khám Bệnh</a>
            <a href="xemchiso.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-heartbeat me-2"></i> Xem Chỉ Số</a>
            <a href="chidinhcls.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-flask me-2"></i> Chỉ Định CLS</a>
            <a href="xemkq.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-microscope me-2"></i> Kết Quả CLS</a>
            <a href="donthuoc.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-prescription me-2"></i> Thêm Đơn Thuốc</a>
            <a href="xemdonthuoc.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-pills me-2"></i> Xem Đơn Thuốc</a>
            <a href="dieutri.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-stethoscope me-2"></i> Kết Luận Điều Trị</a>
            <a href="ravien.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-door-open me-2"></i> Xuất Viện</a>
            <a href="timinravien.php" class="btn btn-modern-outline w-100 text-start"><i class="fas fa-print me-2"></i> In Giấy Xuất Viện</a>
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
            <h2 class="fw-bold text-dark">Tổng Quan Bác Sĩ</h2>
            <div class="text-muted"><i class="fas fa-calendar-alt me-2"></i> <?php echo date('d/m/Y'); ?></div>
        </div>

        <div class="glass-panel p-4 mb-4">
            <h4>Xin chào Bác sĩ <span class="text-primary"><?php echo $_SESSION['ten']; ?></span>!</h4>
            <p class="text-muted">Chào mừng Bác sĩ đến với Hệ thống Quản lý Bệnh án Nội trú. Vui lòng chọn các chức năng bên trái để quản lý bệnh nhân.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-user-injured fa-3x mb-3 text-warning"></i>
                    <h5>Khám Bệnh</h5>
                    <a href="timthembenhan.php" class="btn btn-sm btn-outline-warning mt-2">Thực hiện ngay</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-flask fa-3x mb-3 text-info"></i>
                    <h5>Chỉ Định Cận Lâm Sàng</h5>
                    <a href="chidinhcls.php" class="btn btn-sm btn-outline-info mt-2">Thực hiện ngay</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-prescription-bottle fa-3x mb-3 text-success"></i>
                    <h5>Kê Đơn Thuốc</h5>
                    <a href="donthuoc.php" class="btn btn-sm btn-outline-success mt-2">Thực hiện ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php
}else{
	header("location:../loginbs.php");
}
?>
