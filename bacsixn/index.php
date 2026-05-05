<?php
session_start();
?>
<?php
$level = $_SESSION['levelxn'];
if ($level == 'bacsixn') {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Bác Sĩ Xét Nghiệm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <div class="text-center mb-4 mt-3">
            <i class="fas fa-microscope fa-3x mb-3" style="color: #10b981;"></i>
            <h5 class="fw-bold">Xét Nghiệm</h5>
            <p class="text-muted small"><?php echo $_SESSION['tenxn']; ?> <br> (<?php echo $_SESSION['tdnxn']; ?>)</p>
        </div>
        
        <div class="d-flex flex-column gap-2 mt-2">
            <a href="index.php" class="btn btn-modern w-100 text-start" style="background-color: #10b981; border-color: #10b981;"><i class="fas fa-home me-2"></i> Trang chủ</a>
            <a href="timketqua.php" class="btn btn-modern-outline w-100 text-start" style="color: #10b981; border-color: #10b981;"><i class="fas fa-vial me-2"></i> Thêm KQ Xét Nghiệm</a>
            <a href="xemkq.php" class="btn btn-modern-outline w-100 text-start" style="color: #10b981; border-color: #10b981;"><i class="fas fa-file-medical-alt me-2"></i> Xem KQ Xét Nghiệm</a>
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
            <h2 class="fw-bold text-dark">Tổng Quan Xét Nghiệm</h2>
            <div class="text-muted"><i class="fas fa-calendar-alt me-2"></i> <?php echo date('d/m/Y'); ?></div>
        </div>

        <div class="glass-panel p-4 mb-4">
            <h4>Xin chào Bác sĩ <span style="color: #10b981;"><?php echo $_SESSION['tenxn']; ?></span>!</h4>
            <p class="text-muted">Chào mừng Bác sĩ đến với bộ phận Cận Lâm Sàng. Vui lòng cập nhật kết quả xét nghiệm để bác sĩ điều trị có thể theo dõi.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-vial fa-3x mb-3 text-primary"></i>
                    <h5>Nhập Kết Quả Xét Nghiệm</h5>
                    <a href="timketqua.php" class="btn btn-sm btn-outline-primary mt-2">Thực hiện ngay</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-file-contract fa-3x mb-3 text-info"></i>
                    <h5>Tra Cứu Kết Quả</h5>
                    <a href="xemkq.php" class="btn btn-sm btn-outline-info mt-2">Xem ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php
}else{
	header("location:../loginxn.php");
}
?>
