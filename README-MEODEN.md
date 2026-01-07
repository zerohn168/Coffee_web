# Mèo Đen Coffee ☕🐱

Website quán cà phê Mèo Đen Coffee - Nơi cà phê và mèo hòa quyện

## 🌟 Tính năng

### 📱 Client (Khách hàng)

-   **Trang chủ**: Banner slider, menu nổi bật, tin tức mới nhất, đánh giá khách hàng
-   **Menu**: Xem menu theo danh mục, tìm kiếm, lọc theo giá
-   **Tin tức**: Đọc bài viết, tìm kiếm
-   **Liên hệ**: Form liên hệ với validation
-   **Đánh giá**: Gửi đánh giá với 1-5 sao
-   **Newsletter**: Đăng ký nhận tin qua email
-   **Dark/Light Mode**: Chuyển đổi giao diện sáng/tối
-   **Giờ mở cửa**: Hiển thị trạng thái đang mở/đóng cửa
-   **Bản đồ Google Maps**: Vị trí quán 77 Ng. 27 Đ. Đại Cồ Việt

### 🔐 Admin

-   **Dashboard**: Thống kê tổng quan, menu xem nhiều, tin tức hot
-   **Quản lý danh mục**: CRUD danh mục menu
-   **Quản lý menu**: CRUD món, upload ảnh, nổi bật
-   **Quản lý banner**: CRUD banner slider
-   **Quản lý tin tức**: CRUD bài viết
-   **Quản lý liên hệ**: Xem, đánh dấu đã đọc, xóa (badge thông báo)
-   **Quản lý đánh giá**: Duyệt/ẩn, đánh dấu nổi bật, xóa
-   **Quản lý tài khoản**: CRUD admin users, phân quyền
-   **Newsletter**: Xem danh sách đăng ký, xóa
-   **Media Manager**: Upload, quản lý hình ảnh
-   **Lịch sử hoạt động**: Ghi nhận mọi thao tác
-   **Thùng rác (Soft Delete)**: Khôi phục hoặc xóa vĩnh viễn
-   **Cài đặt**: Giờ mở cửa theo ngày

## 🛠 Công nghệ

-   **Backend**: Laravel 11
-   **Database**: MySQL
-   **Frontend**: Blade Template, CSS custom
-   **Icons**: Font Awesome
-   **Fonts**: Google Fonts (Playfair Display, Open Sans)

## 📁 Cấu trúc Database

### Bảng chính

-   `users` - Tài khoản admin
-   `categories` - Danh mục menu
-   `menus` - Món trong menu
-   `banners` - Banner slider
-   `news` - Bài viết tin tức
-   `contacts` - Liên hệ từ khách
-   `settings` - Cài đặt website

### Bảng mới (Phase 2)

-   `reviews` - Đánh giá khách hàng (1-5 sao, duyệt, nổi bật)
-   `newsletters` - Đăng ký nhận tin
-   `activity_logs` - Lịch sử hoạt động admin
-   `media` - Quản lý file upload
-   `opening_hours` - Giờ mở cửa theo ngày

### Soft Deletes

Các bảng hỗ trợ thùng rác: `menus`, `categories`, `news`, `banners`

## 🚀 Cài đặt

### Yêu cầu

-   PHP >= 8.2
-   MySQL >= 5.7
-   Composer
-   XAMPP/WAMP/Laragon

### Các bước

1. Clone repository

```bash
git clone <repo-url>
cd thuctapcuoikhoa
```

2. Cài đặt dependencies

```bash
composer install
```

3. Tạo file .env

```bash
cp .env.example .env
php artisan key:generate
```

4. Cấu hình database trong .env

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coffee_shop
DB_USERNAME=root
DB_PASSWORD=
```

5. Import database

```bash
mysql -u root coffee_shop < database/coffee_shop.sql
mysql -u root coffee_shop < database/add_new_tables.sql
```

Hoặc chạy migrations:

```bash
php artisan migrate
```

6. Tạo symbolic link cho storage

```bash
php artisan storage:link
```

7. Chạy server

```bash
php artisan serve
```

## 📍 URL

-   Client: http://localhost:8000
-   Admin: http://localhost:8000/admin
-   Login: admin@meodencoffee.com / password

## 🎨 Theme

-   **Màu chính**: Nâu cà phê (#6f4e37)
-   **Màu phụ**: Be (#c4a484)
-   **Màu nhấn**: Xanh lá (#4caf50)
-   **Logo**: Con mèo đen (🐱)

## 📞 Thông tin liên hệ

-   **Địa chỉ**: 77 Ng. 27 Đ. Đại Cồ Việt, Hai Bà Trưng, Hà Nội
-   **Hotline**: 0123 456 789
-   **Email**: contact@meodencoffee.com

---

© 2024 Mèo Đen Coffee - Thực tập cuối khóa
