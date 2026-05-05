<?php
session_start();
?>
<?php
$level = $_SESSION['levelyt'];
if ($level == 'yta') {
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Y Tá</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="dashboard-wrapper">
    <!-- Sidebar -->
    <div class="dashboard-sidebar">
        <div class="text-center mb-4 mt-3">
            <i class="fas fa-user-nurse fa-3x mb-3" style="color: #ec4899;"></i>
            <h5 class="fw-bold">Y Tá</h5>
            <p class="text-muted small"><?php echo $_SESSION['tenyt']; ?> <br> (<?php echo $_SESSION['tdnyt']; ?>)</p>
        </div>
        
        <div class="d-flex flex-column gap-2 mt-2">
            <a href="index.php" class="btn btn-modern w-100 text-start" style="background-color: #ec4899; border-color: #ec4899;"><i class="fas fa-home me-2"></i> Trang chủ</a>
            <a href="timthemchiso.php" class="btn btn-modern-outline w-100 text-start" style="color: #ec4899; border-color: #ec4899;"><i class="fas fa-heartbeat me-2"></i> Thêm Chỉ Số Sinh Tồn</a>
            <a href="xemdonthuoc.php" class="btn btn-modern-outline w-100 text-start" style="color: #ec4899; border-color: #ec4899;"><i class="fas fa-pills me-2"></i> Xem Đơn Thuốc</a>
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
            <h2 class="fw-bold text-dark">Tổng Quan Y Tá</h2>
            <div class="text-muted"><i class="fas fa-calendar-alt me-2"></i> <?php echo date('d/m/Y'); ?></div>
        </div>

        <div class="glass-panel p-4 mb-4">
            <h4>Xin chào Y Tá <span style="color: #ec4899;"><?php echo $_SESSION['tenyt']; ?></span>!</h4>
            <p class="text-muted">Chào mừng Y tá đến với Hệ thống Quản lý Bệnh án Nội trú. Tại đây bạn có thể cập nhật chỉ số sinh tồn và xem y lệnh thuốc.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-heartbeat fa-3x mb-3 text-danger"></i>
                    <h5>Đo Chỉ Số Sinh Tồn</h5>
                    <a href="timthemchiso.php" class="btn btn-sm btn-outline-danger mt-2">Cập nhật ngay</a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card p-4 text-center h-100">
                    <i class="fas fa-pills fa-3x mb-3 text-success"></i>
                    <h5>Kiểm Tra Đơn Thuốc</h5>
                    <a href="xemdonthuoc.php" class="btn btn-sm btn-outline-success mt-2">Xem ngay</a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php
}else{
	header("location:../loginyt.php");
}
?>
