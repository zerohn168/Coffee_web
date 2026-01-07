## 🖼️ Hướng dẫn Upload và Quản lý Hình ảnh

### Upload ảnh trong quản lý Menu

#### Khi thêm món mới:

1. Vào **Admin** → **Menu** → **Thêm món mới**
2. Điền thông tin món (tên, giá, mô tả...)
3. Tại trường **Hình ảnh**, click chọn file ảnh
4. Sau khi chọn, ảnh sẽ hiển thị preview ngay bên dưới
5. Click **Lưu món** để hoàn tất

#### Khi chỉnh sửa món:

1. Vào **Admin** → **Menu** → Click nút **Sửa** (icon bút) ở món cần chỉnh sửa
2. Bạn sẽ thấy **Ảnh hiện tại** đang được sử dụng
3. Để thay đổi ảnh:
    - Click chọn file ảnh mới
    - Ảnh mới sẽ hiển thị preview ở mục **Ảnh mới**
    - Ảnh cũ vẫn hiển thị để so sánh
4. Click **Cập nhật món** để lưu thay đổi

### Yêu cầu ảnh:

-   **Định dạng**: JPG, JPEG, PNG, GIF
-   **Kích thước tối đa**: 2MB
-   **Kích thước khuyến nghị**: 800x600 px hoặc tỷ lệ 4:3

### Lưu ý:

-   Ảnh được lưu trong thư mục `storage/app/public/menus`
-   Ảnh cũ sẽ tự động bị xóa khi upload ảnh mới
-   Nếu không upload ảnh, hệ thống sẽ hiển thị ảnh placeholder mặc định
-   Ảnh sẽ hiển thị ngay trong danh sách menu sau khi lưu

### Kiểm tra ảnh có hiển thị không:

1. **Kiểm tra Storage Link**:

    ```bash
    php artisan storage:link
    ```

    Lệnh này tạo liên kết từ `public/storage` → `storage/app/public`

2. **Kiểm tra thư mục**:

    - Đảm bảo thư mục `storage/app/public/menus` tồn tại
    - Kiểm tra quyền ghi của thư mục storage

3. **Xóa cache**:
    ```bash
    php artisan cache:clear
    php artisan view:clear
    ```

### Xử lý lỗi thường gặp:

#### Lỗi: Ảnh không hiển thị sau khi upload

**Nguyên nhân**: Storage link chưa được tạo
**Giải pháp**:

```bash
php artisan storage:link
```

#### Lỗi: "The image failed to upload"

**Nguyên nhân**:

-   File quá lớn (>2MB)
-   Định dạng không được hỗ trợ
-   Thư mục storage không có quyền ghi

**Giải pháp**:

1. Giảm kích thước ảnh
2. Chuyển đổi sang định dạng JPG/PNG
3. Kiểm tra quyền thư mục storage

#### Lỗi: Ảnh bị lỗi (broken image icon)

**Nguyên nhân**: Đường dẫn ảnh không đúng
**Giải pháp**:

1. Kiểm tra file ảnh có tồn tại trong `storage/app/public/menus`
2. Kiểm tra symbolic link `public/storage` có trỏ đúng không
3. Refresh lại trang (Ctrl + F5)

### URL của ảnh:

-   Ảnh được lưu: `storage/app/public/menus/tên-file.jpg`
-   URL truy cập: `http://localhost:8000/storage/menus/tên-file.jpg`

### Preview ảnh:

-   Khi chọn file ảnh mới, hệ thống sẽ tự động hiển thị preview
-   Không cần upload để xem ảnh trước
-   Preview giúp bạn kiểm tra ảnh trước khi lưu
