# Hệ Thống Quản Lý Bệnh Án Nội Trú (Inpatient Management System)

Một hệ thống quản lý bệnh viện nội trú được phát triển bằng PHP và MySQL, với giao diện Premium Glassmorphism hiện đại và thân thiện với người dùng. Hệ thống hỗ trợ quy trình khám chữa bệnh từ lúc tiếp đón đến khi xuất viện.

## 🚀 Tính năng nổi bật (Features)

*   **Giao diện Premium Glassmorphism**: Thiết kế hiện đại, responsive, mang lại trải nghiệm người dùng cao cấp cấp độ toàn ứng dụng.
*   **Phân quyền đa vai trò (Role-Based Access Control)**:
    *   👨‍⚕️ **Bác sĩ (Doctor)**: Theo dõi bệnh án, kê đơn thuốc, ra y lệnh và theo dõi điều trị.
    *   👩‍⚕️ **Y tá (Nurse)**: Cập nhật tình trạng chăm sóc bệnh nhân, thực hiện y lệnh của bác sĩ.
    *   🧪 **Bác sĩ Xét nghiệm (Lab Tech)**: Cập nhật kết quả cận lâm sàng, xét nghiệm.
    *   🛎️ **Lễ tân (Receptionist)**: Tiếp đón bệnh nhân, sắp xếp phòng/giường bệnh.
    *   🛌 **Bệnh nhân (Patient)**: Tra cứu thông tin bệnh án, quá trình điều trị và chi phí.
    *   👑 **Admin**: Quản lý toàn bộ hệ thống, nhân sự, danh mục khoa phòng.
*   **Tìm kiếm bệnh nhân nhanh chóng**: Tra cứu dễ dàng theo tên, số điện thoại hoặc mã bệnh nhân ngay tại trang chủ.
*   **Đồng bộ & Báo cáo**: Đồng bộ dữ liệu toàn diện giữa các khoa phòng, xuất báo cáo tức thời.
*   **Bảo mật & Tối ưu hóa CSDL**: Dữ liệu mã hóa an toàn, xử lý triệt để lỗi hiển thị ký tự tiếng Việt (UTF-8).

## 📂 Cấu trúc thư mục (Folder Structure)

```text
quanlinoitru/
│
├── admin/               # Module dành cho Quản trị viên
├── bacsi/               # Module dành cho Bác sĩ điều trị
├── bacsixn/             # Module dành cho Bác sĩ xét nghiệm
├── benhnhan/            # Module dành cho Bệnh nhân
├── letan/               # Module dành cho Lễ tân
├── yta/                 # Module dành cho Y tá
│
├── CSDL/                # Chứa file SQL để import database (benhvien.sql)
├── assets/              # Chứa CSS, JS, Images (Giao diện Glassmorphism, style.css)
│
├── index.php            # Trang chủ hệ thống & Tra cứu nhanh
├── search_patient.php   # Xử lý tính năng tra cứu thông tin
├── login*.php           # Các trang đăng nhập riêng biệt theo từng vai trò
└── ...                  # Các file chức năng khác
```

## 🛠️ Công nghệ sử dụng (Technologies)

*   **Frontend**: HTML5, CSS3 (Custom Premium CSS), Bootstrap 5, FontAwesome 6.
*   **Backend**: PHP.
*   **Database**: MySQL.

## ⚙️ Hướng dẫn cài đặt (Installation)

1.  **Clone repository** hoặc tải mã nguồn về máy:
    ```bash
    git clone https://github.com/minn611/Hospital.git
    ```
2.  **Chuẩn bị môi trường**: Cài đặt phần mềm máy chủ ảo như XAMPP, WAMP hoặc Laragon.
3.  **Di chuyển mã nguồn**: Chuyển toàn bộ thư mục dự án vào thư mục gốc của web server (`htdocs` đối với XAMPP, hoặc `www` đối với WAMP/Laragon).
4.  **Cấu hình Database**:
    *   Khởi động Apache và MySQL.
    *   Mở trình duyệt và truy cập phpMyAdmin (thường là `http://localhost/phpmyadmin`).
    *   Tạo một database mới (ví dụ: `benhvien`).
    *   Import file SQL từ đường dẫn `CSDL/benhvien.sql` vào database vừa tạo.
5.  **Cấu hình kết nối**: Kiểm tra các file kết nối database trong source code để đảm bảo thông tin kết nối (hostname, username, password, tên database) là chính xác với môi trường của bạn.
6.  **Khởi chạy hệ thống**: Truy cập `http://localhost/quanlinoitru` (hoặc tên thư mục tương ứng) trên trình duyệt để bắt đầu trải nghiệm.

## 🤝 Đóng góp (Contributing)

Nếu bạn muốn đóng góp cho dự án, vui lòng fork repository, tạo branch mới với tính năng của bạn và gửi Pull Request. Các báo cáo lỗi (Issues) cũng rất được hoan nghênh.

## 📄 Giấy phép (License)

Dự án này được phát triển phục vụ mục đích quản lý bệnh viện nội trú và học tập nghiên cứu.

---
*Được thiết kế và nâng cấp giao diện thành công với ❤️.*
