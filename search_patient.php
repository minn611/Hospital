<?php
require_once("admin/lib/connection.php"); // Kết nối cơ sở dữ liệu

// Kiểm tra xem có query hay không
if (isset($_GET['query'])) {
    $searchQuery = trim($_GET['query']);

    // Bảo vệ khỏi SQL Injection
    $safeQuery = mysqli_real_escape_string($conn, $searchQuery);

    // Tìm kiếm trong cơ sở dữ liệu
    $query = "SELECT * FROM benhnhannoitru WHERE mabn LIKE '%$safeQuery%' OR hotenbn LIKE '%$safeQuery%'";
    $result = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết Quả Tìm Kiếm Bệnh Nhân</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .qr-code {
            width: 100px;
            height: 100px;
            border: 1px solid #ddd;
            margin: auto;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h1 class="text-center">Kết Quả Tìm Kiếm</h1>
    <div class="mt-4">
        <?php if (isset($result) && mysqli_num_rows($result) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Mã Bệnh Nhân</th>
                        <th>Họ Tên</th>
                        <th>Ngày Sinh</th>
                        <th>Giới Tính</th>
                        <th>Địa Chỉ</th>
                        <th>Trạng Thái</th>
                        <th>Đối Tượng</th>
                        <th>Mã QR</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td class="fw-bold text-primary"><?php echo htmlspecialchars($row['mabn']); ?></td>
                            <td><?php echo htmlspecialchars($row['hotenbn']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($row['ngaysinhbn'])); ?></td>
                            <td><?php echo htmlspecialchars($row['gioitinh']); ?></td>
                            <td><?php echo htmlspecialchars($row['diachibn']); ?></td>
                            <td><span class="badge bg-<?php echo ($row['trangthai'] == 'Đã Xuất Viện') ? 'success' : 'warning text-dark'; ?> px-2 py-1"><?php echo htmlspecialchars($row['trangthai']); ?></span></td>
                            <td><?php echo htmlspecialchars($row['doituongbn']); ?></td>
                            <td>
                                <div class="qr-code border-0 shadow-sm rounded" style="overflow:hidden;">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?php echo urlencode($row['mabn']); ?>" alt="QR Code" style="width:100%; height:auto;">
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center text-danger">Không tìm thấy kết quả nào phù hợp.</p>
        <?php endif; ?>
    </div>
    <div class="text-center mt-4">
        <a href="index.php" class="btn btn-secondary">Quay Lại Trang Chủ</a>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
