<?php
// Giao diện trang index.php được cải tiến với Premium UI & Glassmorphism
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Quản Lý Bệnh Án Nội Trú</title>
    <!-- Bootstrap 5 for layout -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Premium CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- Animated Background Shapes -->
<div class="bg-shape bg-shape-1"></div>
<div class="bg-shape bg-shape-2"></div>

<div class="container pb-5">
    <!-- Hero Section -->
    <div class="hero-section">
        <h1 class="hero-title">Quản Lý Bệnh Án Nội Trú</h1>
        <p class="hero-subtitle">Giải pháp toàn diện giúp theo dõi, cập nhật và bảo mật dữ liệu y tế của bệnh nhân một cách hiệu quả và chuyên nghiệp nhất.</p>
        
        <!-- Search Bar -->
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="glass-panel p-2">
                    <form action="search_patient.php" method="GET" class="d-flex align-items-center">
                        <span class="ps-3 text-muted"><i class="fas fa-search"></i></span>
                        <input type="text" name="query" class="form-control modern-input border-0 bg-transparent shadow-none" placeholder="Nhập tên, số điện thoại hoặc mã bệnh nhân..." required>
                        <button type="submit" class="btn btn-modern rounded-pill px-4 py-2 ms-2">Tra Cứu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Roles Section -->
    <div class="mb-5">
        <h3 class="text-center mb-4 fw-bold text-dark">Đăng nhập theo vai trò</h3>
        <div class="row justify-content-center g-4">
            
            <div class="col-md-6 col-lg-4">
                <a href="loginbs.php" class="text-decoration-none text-dark">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-user-md fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Bác Sĩ</h4>
                        <p class="text-muted mb-0 small">Kê đơn, theo dõi điều trị.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="loginbn.php" class="text-decoration-none text-dark">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="feature-icon mb-3" style="color: #8b5cf6;">
                            <i class="fas fa-procedures fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Bệnh Nhân</h4>
                        <p class="text-muted mb-0 small">Tra cứu thông tin điều trị, chi phí.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="loginyt.php" class="text-decoration-none text-dark">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="feature-icon mb-3" style="color: #ec4899;">
                            <i class="fas fa-user-nurse fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Y Tá</h4>
                        <p class="text-muted mb-0 small">Chăm sóc, thực hiện y lệnh.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="loginlt.php" class="text-decoration-none text-dark">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="feature-icon mb-3" style="color: #f59e0b;">
                            <i class="fas fa-concierge-bell fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Lễ Tân</h4>
                        <p class="text-muted mb-0 small">Tiếp đón, xếp giường bệnh.</p>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="loginxn.php" class="text-decoration-none text-dark">
                    <div class="glass-card p-4 text-center h-100">
                        <div class="feature-icon mb-3" style="color: #10b981;">
                            <i class="fas fa-microscope fa-2x"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Xét Nghiệm</h4>
                        <p class="text-muted mb-0 small">Cập nhật kết quả cận lâm sàng.</p>
                    </div>
                </a>
            </div>

        </div>
    </div>

    <!-- Features Section -->
    <div class="row g-4 mt-2">
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="fas fa-shield-alt fa-3x mb-3 text-success"></i>
                <h5 class="feature-title">Bảo Mật Dữ Liệu</h5>
                <p class="text-muted small">Mọi dữ liệu bệnh án đều được mã hóa và bảo mật với tiêu chuẩn cao nhất.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="fas fa-chart-line fa-3x mb-3 text-warning"></i>
                <h5 class="feature-title">Báo Cáo Tức Thời</h5>
                <p class="text-muted small">Hệ thống báo cáo thông minh, trích xuất dữ liệu nhanh chóng chỉ với vài click.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card p-4 text-center h-100">
                <i class="fas fa-sync-alt fa-3x mb-3 text-info"></i>
                <h5 class="feature-title">Đồng Bộ Toàn Diện</h5>
                <p class="text-muted small">Liên kết chặt chẽ giữa các khoa phòng: Khám bệnh, Cận lâm sàng, Nội trú.</p>
            </div>
        </div>
    </div>

</div>

<footer class="text-center py-4 mt-auto">
    <p class="mb-0 text-muted small">&copy; 2025 Hệ Thống Quản Lý Bệnh Án. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
