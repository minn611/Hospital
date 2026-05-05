<?php

$server_username = "root"; // Thay bằng tên tài khoản MySQL của bạn
$server_password = "";     // Thay bằng mật khẩu của tài khoản
$server_host = "localhost"; // Thay bằng địa chỉ máy chủ MySQL
$database = 'benhvien';    // Thay bằng tên CSDL của bạn

// Kết nối tới MySQL
$conn = mysqli_connect($server_host, $server_username, $server_password, $database);

// Kiểm tra kết nối
if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}

// Cài đặt kiểu chữ UTF-8
if (!mysqli_query($conn, "SET NAMES 'UTF8'")) {
    die("Không thể cài đặt UTF8: " . mysqli_error($conn));
}

echo "Kết nối thành công!";
?>
