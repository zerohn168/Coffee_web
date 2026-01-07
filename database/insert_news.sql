-- Import dữ liệu tin tức mẫu
USE coffee_shop;

-- Xóa tin tức cũ (nếu có)
DELETE FROM news;

-- Thêm tin tức mới
INSERT INTO news (title, slug, excerpt, content, is_active, views, published_at, created_at, updated_at) VALUES
('Khai trương chi nhánh mới tại Quận 1', 'khai-truong-chi-nhanh-moi-tai-quan-1', 
'Mèo Đen Coffee vui mừng thông báo khai trương chi nhánh mới tại trung tâm Quận 1.', 
'<p>Mèo Đen Coffee vui mừng thông báo khai trương chi nhánh mới tại trung tâm Quận 1, TP.HCM.</p><p>Địa chỉ: 123 Nguyễn Huệ, Quận 1</p><p>Chương trình khai trương:</p><ul><li>Giảm 50% tất cả đồ uống trong 3 ngày đầu</li><li>Tặng 1 ly cà phê miễn phí cho 100 khách hàng đầu tiên mỗi ngày</li></ul>', 
1, 150, '2026-01-01 10:00:00', NOW(), NOW()),

('Chương trình khuyến mãi tháng 1/2026', 'chuong-trinh-khuyen-mai-thang-1-2026', 
'Mua 1 tặng 1 áp dụng cho tất cả đồ uống vào các ngày thứ 3 hàng tuần.', 
'<p>Nhân dịp năm mới 2026, Mèo Đen Coffee triển khai chương trình khuyến mãi đặc biệt:</p><ul><li>Mua 1 tặng 1 áp dụng cho tất cả đồ uống vào các ngày thứ 3 hàng tuần</li><li>Giảm 15% cho hóa đơn từ 200.000đ</li><li>Tích điểm đổi quà hấp dẫn</li></ul>', 
1, 89, '2026-01-01 08:00:00', NOW(), NOW()),

('Bí quyết pha cà phê ngon tại nhà', 'bi-quyet-pha-ca-phe-ngon-tai-nha', 
'Chia sẻ những bí quyết để pha được ly cà phê ngon đúng chuẩn barista.', 
'<p>Để có một ly cà phê ngon, bạn cần chú ý các yếu tố sau:</p><h3>1. Chọn hạt cà phê chất lượng</h3><p>Hạt cà phê tươi, rang mới trong vòng 2 tuần sẽ cho hương vị tốt nhất.</p><h3>2. Tỷ lệ nước và cà phê</h3><p>Tỷ lệ vàng là 1:15 (1g cà phê : 15ml nước)</p><h3>3. Nhiệt độ nước</h3><p>Nhiệt độ lý tưởng là 90-96°C</p>', 
1, 234, '2026-01-01 06:00:00', NOW(), NOW());

SELECT * FROM news;
