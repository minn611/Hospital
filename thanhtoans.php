<?php
require_once("admin/lib/connection.php"); // Kết nối cơ sở dữ liệu

function calculateTotal($admissionDate, $dischargeDate, $dailyCost, $insuranceRate) {
    $admission = new DateTime($admissionDate);
    $discharge = new DateTime($dischargeDate);
    $interval = $admission->diff($discharge);
    $days = $interval->days + 1; // Tính cả ngày nhập viện

    $totalCost = $days * $dailyCost;
    $discountedCost = $totalCost * (1 - $insuranceRate / 100);

    return [$totalCost, $discountedCost];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admissionDate = $_POST['admission_date'];
    $dischargeDate = $_POST['discharge_date'];
    $dailyCost = 500000; // Chi phí mỗi ngày (500,000 VND)
    $insuranceRate = $_POST['insurance_rate']; // Phần trăm bảo hiểm áp dụng

    list($totalCost, $discountedCost) = calculateTotal($admissionDate, $dischargeDate, $dailyCost, $insuranceRate);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh Toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h1 class="text-center">Thanh Toán Chi Phí</h1>

    <form action="" method="POST" class="mt-4">
        <div class="mb-3">
            <label for="admission_date" class="form-label">Ngày Nhập Viện</label>
            <input type="date" class="form-control" id="admission_date" name="admission_date" required>
        </div>

        <div class="mb-3">
            <label for="discharge_date" class="form-label">Ngày Ra Viện</label>
            <input type="date" class="form-control" id="discharge_date" name="discharge_date" required>
        </div>

        <div class="mb-3">
            <label for="insurance_rate" class="form-label">Tỉ Lệ Bảo Hiểm Y Tế (%)</label>
            <input type="number" class="form-control" id="insurance_rate" name="insurance_rate" value="80" required>
        </div>

        <button type="submit" class="btn btn-primary">Tính Toán</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <div class="mt-5">
            <h2>Kết Quả Thanh Toán</h2>
            <p><strong>Tổng Chi Phí:</strong> <?php echo number_format($totalCost); ?> VND</p>
            <p><strong>Chi Phí Sau Bảo Hiểm:</strong> <?php echo number_format($discountedCost); ?> VND</p>
        </div>
    <?php endif; ?>

    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">Quay Lại Trang Chủ</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
