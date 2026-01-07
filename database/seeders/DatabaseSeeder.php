<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo Admin
        DB::table('users')->insert([
            'name' => 'Admin',
            'email' => 'admin@meoden.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Tạo danh mục
        $categories = [
            ['name' => 'Cà Phê', 'slug' => 'ca-phe', 'description' => 'Các loại cà phê đặc biệt', 'sort_order' => 1],
            ['name' => 'Trà', 'slug' => 'tra', 'description' => 'Trà ngon từ các vùng miền', 'sort_order' => 2],
            ['name' => 'Sinh Tố', 'slug' => 'sinh-to', 'description' => 'Sinh tố trái cây tươi mát', 'sort_order' => 3],
            ['name' => 'Nước Ép', 'slug' => 'nuoc-ep', 'description' => 'Nước ép tươi nguyên chất', 'sort_order' => 4],
            ['name' => 'Bánh Ngọt', 'slug' => 'banh-ngot', 'description' => 'Bánh ngọt thơm ngon', 'sort_order' => 5],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->insert(array_merge($category, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Tạo menu
        $menus = [
            ['category_id' => 1, 'name' => 'Cà Phê Đen', 'slug' => 'ca-phe-den', 'description' => 'Cà phê đen đậm đà, hương vị truyền thống Việt Nam', 'price' => 25000, 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => 1, 'name' => 'Cà Phê Sữa', 'slug' => 'ca-phe-sua', 'description' => 'Cà phê sữa đá thơm béo, ngọt ngào', 'price' => 30000, 'is_featured' => true, 'sort_order' => 2],
            ['category_id' => 1, 'name' => 'Cappuccino', 'slug' => 'cappuccino', 'description' => 'Cappuccino chuẩn Ý với lớp foam mịn màng', 'price' => 45000, 'is_featured' => true, 'sort_order' => 3],
            ['category_id' => 1, 'name' => 'Latte', 'slug' => 'latte', 'description' => 'Latte mềm mại với sữa tươi béo ngậy', 'price' => 45000, 'is_featured' => false, 'sort_order' => 4],
            ['category_id' => 1, 'name' => 'Americano', 'slug' => 'americano', 'description' => 'Americano đậm đà cho người sành cà phê', 'price' => 40000, 'is_featured' => false, 'sort_order' => 5],
            ['category_id' => 1, 'name' => 'Espresso', 'slug' => 'espresso', 'description' => 'Espresso nguyên chất, đậm đặc', 'price' => 35000, 'is_featured' => false, 'sort_order' => 6],
            ['category_id' => 2, 'name' => 'Trà Đào Cam Sả', 'slug' => 'tra-dao-cam-sa', 'description' => 'Trà đào thơm mát với cam và sả tươi', 'price' => 35000, 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => 2, 'name' => 'Trà Sen Vàng', 'slug' => 'tra-sen-vang', 'description' => 'Trà sen thanh mát, hương thơm dịu nhẹ', 'price' => 40000, 'is_featured' => true, 'sort_order' => 2],
            ['category_id' => 2, 'name' => 'Trà Ô Long', 'slug' => 'tra-o-long', 'description' => 'Trà Ô Long nguyên chất từ Đài Loan', 'price' => 35000, 'is_featured' => false, 'sort_order' => 3],
            ['category_id' => 2, 'name' => 'Hồng Trà', 'slug' => 'hong-tra', 'description' => 'Hồng trà thơm ngon, hậu vị ngọt dịu', 'price' => 30000, 'is_featured' => false, 'sort_order' => 4],
            ['category_id' => 3, 'name' => 'Sinh Tố Bơ', 'slug' => 'sinh-to-bo', 'description' => 'Sinh tố bơ béo ngậy, bổ dưỡng', 'price' => 40000, 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => 3, 'name' => 'Sinh Tố Xoài', 'slug' => 'sinh-to-xoai', 'description' => 'Sinh tố xoài tươi mát, ngọt tự nhiên', 'price' => 35000, 'is_featured' => false, 'sort_order' => 2],
            ['category_id' => 3, 'name' => 'Sinh Tố Dâu', 'slug' => 'sinh-to-dau', 'description' => 'Sinh tố dâu tây tươi, vitamin dồi dào', 'price' => 40000, 'is_featured' => false, 'sort_order' => 3],
            ['category_id' => 4, 'name' => 'Nước Ép Cam', 'slug' => 'nuoc-ep-cam', 'description' => 'Nước ép cam tươi 100%, giàu vitamin C', 'price' => 35000, 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => 4, 'name' => 'Nước Ép Dưa Hấu', 'slug' => 'nuoc-ep-dua-hau', 'description' => 'Nước ép dưa hấu mát lạnh, giải nhiệt', 'price' => 30000, 'is_featured' => false, 'sort_order' => 2],
            ['category_id' => 5, 'name' => 'Bánh Tiramisu', 'slug' => 'banh-tiramisu', 'description' => 'Bánh Tiramisu mềm mịn, vị cà phê đặc trưng', 'price' => 55000, 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => 5, 'name' => 'Bánh Croissant', 'slug' => 'banh-croissant', 'description' => 'Bánh sừng bò giòn tan, thơm bơ', 'price' => 35000, 'is_featured' => false, 'sort_order' => 2],
        ];

        foreach ($menus as $menu) {
            DB::table('menus')->insert(array_merge($menu, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Tạo banners
        $banners = [
            ['title' => 'Chào mừng đến Mèo Đen Coffee', 'description' => 'Thưởng thức hương vị cà phê đích thực', 'image' => 'banners/banner1.jpg', 'sort_order' => 1],
            ['title' => 'Khuyến mãi mùa hè', 'description' => 'Giảm 20% tất cả đồ uống vào thứ 7', 'image' => 'banners/banner2.jpg', 'sort_order' => 2],
            ['title' => 'Menu mới', 'description' => 'Khám phá các món đồ uống mới của chúng tôi', 'image' => 'banners/banner3.jpg', 'sort_order' => 3],
        ];

        foreach ($banners as $banner) {
            DB::table('banners')->insert(array_merge($banner, [
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Tạo tin tức
        $news = [
            [
                'title' => 'Khai trương chi nhánh mới tại Quận 1',
                'slug' => 'khai-truong-chi-nhanh-moi-tai-quan-1',
                'excerpt' => 'Mèo Đen Coffee vui mừng thông báo khai trương chi nhánh mới tại trung tâm Quận 1.',
                'content' => '<p>Mèo Đen Coffee vui mừng thông báo khai trương chi nhánh mới tại trung tâm Quận 1, TP.HCM.</p><p>Địa chỉ: 123 Nguyễn Huệ, Quận 1</p><p>Chương trình khai trương:</p><ul><li>Giảm 50% tất cả đồ uống trong 3 ngày đầu</li><li>Tặng 1 ly cà phê miễn phí cho 100 khách hàng đầu tiên mỗi ngày</li></ul>',
                'views' => 150,
            ],
            [
                'title' => 'Chương trình khuyến mãi tháng 1/2026',
                'slug' => 'chuong-trinh-khuyen-mai-thang-1-2026',
                'excerpt' => 'Mua 1 tặng 1 áp dụng cho tất cả đồ uống vào các ngày thứ 3 hàng tuần.',
                'content' => '<p>Nhân dịp năm mới 2026, Mèo Đen Coffee triển khai chương trình khuyến mãi đặc biệt:</p><ul><li>Mua 1 tặng 1 áp dụng cho tất cả đồ uống vào các ngày thứ 3 hàng tuần</li><li>Giảm 15% cho hóa đơn từ 200.000đ</li><li>Tích điểm đổi quà hấp dẫn</li></ul>',
                'views' => 89,
            ],
            [
                'title' => 'Bí quyết pha cà phê ngon tại nhà',
                'slug' => 'bi-quyet-pha-ca-phe-ngon-tai-nha',
                'excerpt' => 'Chia sẻ những bí quyết để pha được ly cà phê ngon đúng chuẩn barista.',
                'content' => '<p>Để có một ly cà phê ngon, bạn cần chú ý các yếu tố sau:</p><h3>1. Chọn hạt cà phê chất lượng</h3><p>Hạt cà phê tươi, rang mới trong vòng 2 tuần sẽ cho hương vị tốt nhất.</p><h3>2. Tỷ lệ nước và cà phê</h3><p>Tỷ lệ vàng là 1:15 (1g cà phê : 15ml nước)</p><h3>3. Nhiệt độ nước</h3><p>Nhiệt độ lý tưởng là 90-96°C</p>',
                'views' => 234,
            ],
        ];

        foreach ($news as $item) {
            DB::table('news')->insert(array_merge($item, [
                'is_active' => true,
                'published_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }

        // Tạo settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Mèo Đen Coffee'],
            ['key' => 'site_slogan', 'value' => 'Nơi hội tụ của những tâm hồn yêu cà phê'],
            ['key' => 'site_description', 'value' => 'Quán cà phê Mèo Đen - Không gian ấm cúng, cà phê thơm ngon'],
            ['key' => 'site_email', 'value' => 'contact@meoden.com'],
            ['key' => 'site_phone', 'value' => '0909 123 456'],
            ['key' => 'site_address', 'value' => '123 Đường ABC, Quận XYZ, TP.HCM'],
            ['key' => 'site_facebook', 'value' => 'https://facebook.com/meodencoffee'],
            ['key' => 'site_instagram', 'value' => 'https://instagram.com/meodencoffee'],
            ['key' => 'working_hours', 'value' => 'Thứ 2 - Chủ nhật: 7:00 - 22:00'],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->insert(array_merge($setting, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
