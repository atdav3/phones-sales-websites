# Website Bán Điện Thoại - ATH SHOP

Website bán điện thoại và máy tính được xây dựng bằng PHP và MySQL. Dự án bao gồm hệ thống quản lý sản phẩm, giỏ hàng, đặt hàng và trang quản trị admin.

## 🚀 Tính năng

### Người dùng
- ✅ Xem danh sách sản phẩm (điện thoại, máy tính)
- ✅ Tìm kiếm sản phẩm
- ✅ Xem chi tiết sản phẩm
- ✅ Thêm sản phẩm vào giỏ hàng
- ✅ Quản lý giỏ hàng
- ✅ Đặt hàng và thanh toán
- ✅ Đăng ký/Đăng nhập tài khoản
- ✅ Quản lý thông tin cá nhân
- ✅ Xem lịch sử đơn hàng
- ✅ Xem thông tin khuyến mãi, bảo hành, dịch vụ

### Quản trị viên
- ✅ Đăng nhập hệ thống admin
- ✅ Quản lý sản phẩm (thêm, sửa, xóa)
- ✅ Quản lý danh mục sản phẩm
- ✅ Quản lý đơn hàng
- ✅ Quản lý thành viên
- ✅ Quản lý phản hồi
- ✅ Quản lý tài khoản admin

## 📋 Yêu cầu hệ thống

- PHP 5.6 trở lên
- MySQL 5.6 trở lên
- Apache/Nginx web server
- Trình duyệt web hiện đại (Chrome, Firefox, Edge, Safari)

## 🛠️ Cài đặt

### Bước 1: Clone repository

```bash
git clone https://github.com/atdav3/phones-sales-websites.git
cd phones-sales-websites
```

### Bước 2: Cấu hình Database

1. Tạo database MySQL với tên `sanpham` (hoặc tên khác tùy bạn)
2. Import file database từ `ATHSHOP/Database/ishop_db.sql` vào MySQL
3. Cập nhật thông tin kết nối database trong file:
   - `ATHSHOP/MYSQL/connectmysql.php`
   - `ATHSHOP/Admin/MYSQL/connectmysql.php`

```php
$servername = "localhost";
$username = "root";        // Thay đổi theo cấu hình của bạn
$password = "";            // Thay đổi theo cấu hình của bạn
$dbname = "sanpham";       // Thay đổi nếu bạn dùng tên database khác
```

### Bước 3: Cấu hình Web Server

#### Với XAMPP/WAMP:
1. Copy thư mục `ATHSHOP` vào thư mục `htdocs` (XAMPP) hoặc `www` (WAMP)
2. Truy cập: `http://localhost/ATHSHOP/`

#### Với Apache:
1. Cấu hình VirtualHost trỏ đến thư mục `ATHSHOP`
2. Hoặc đặt thư mục `ATHSHOP` vào DocumentRoot

### Bước 4: Phân quyền thư mục

Đảm bảo thư mục `upload` có quyền ghi để upload ảnh sản phẩm:
```bash
chmod 755 ATHSHOP/upload
```

## 📁 Cấu trúc thư mục

```
ATHSHOP/
├── Admin/              # Trang quản trị
│   ├── MYSQL/         # File kết nối database cho admin
│   ├── sanpham/       # Quản lý sản phẩm
│   └── ...
├── css/               # File CSS
├── js/                # File JavaScript
├── img/               # Hình ảnh giao diện
├── upload/            # Thư mục upload ảnh sản phẩm
├── Database/          # File SQL database
├── MYSQL/             # File kết nối database
├── sanpham/           # Trang hiển thị sản phẩm
├── index.php          # Trang chủ
└── ...
```

## 🔐 Tài khoản mặc định

Sau khi import database, bạn có thể đăng nhập admin với các tài khoản có sẵn trong database (xem file `ishop_db.sql`).

**Lưu ý:** Vui lòng đổi mật khẩu sau khi cài đặt!

## 🎨 Công nghệ sử dụng

- **Backend:** PHP
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript
- **Libraries:** jQuery, Bootstrap

## 📝 Ghi chú

- Dự án này được phát triển cho mục đích học tập và tham khảo
- Vui lòng cập nhật thông tin kết nối database trước khi sử dụng
- Đảm bảo bảo mật thông tin kết nối database trong môi trường production

## 📄 License

Dự án này được phát hành dưới dạng mã nguồn mở.

## 👤 Tác giả

**atdav3**

- GitHub: [@atdav3](https://github.com/atdav3)

## 🙏 Lời cảm ơn

Cảm ơn bạn đã quan tâm đến dự án này!

