<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $settings['site_description'] ?? 'Mèo Đen Coffee - Quán cà phê thơm ngon' }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mèo Đen Coffee') - {{ $settings['site_name'] ?? 'Mèo Đen Coffee' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/client.css') }}">
    
    @stack('styles')
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <a href="{{ route('home') }}" class="logo">
                    @if(!empty($settings['site_logo']))
                        <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Mèo Đen Coffee' }}" class="logo-image">
                    @else
                        <span class="logo-icon">🐱</span>
                        <span class="logo-text">{{ $settings['site_name'] ?? 'Mèo Đen Coffee' }}</span>
                    @endif
                </a>
                
                <button class="nav-toggle" id="navToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="nav-menu" id="navMenu">
                    <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Trang chủ</a></li>
                    <li><a href="{{ route('menu') }}" class="{{ request()->routeIs('menu*') ? 'active' : '' }}">Menu</a></li>
                    <li><a href="{{ route('news') }}" class="{{ request()->routeIs('news*') ? 'active' : '' }}">Tin tức</a></li>
                    <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact*') ? 'active' : '' }}">Liên hệ</a></li>
                    <li>
                        <a href="{{ route('search') }}" class="search-btn" title="Tìm kiếm">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                </ul>
                
                <!-- Theme Toggle -->
                <button class="theme-toggle" id="themeToggle" title="Chuyển chế độ sáng/tối">
                    <i class="fas fa-moon"></i>
                </button>
            </div>
        </nav>
    </header>

    <!-- Opening Status -->
    @php
        $isOpen = \App\Models\OpeningHour::isOpenNow();
        $todayHours = \App\Models\OpeningHour::getTodayHours();
    @endphp
    @if($todayHours)
    <div class="opening-status {{ $isOpen ? 'open' : 'closed' }}">
        <div class="container">
            <i class="fas fa-clock"></i>
            @if($todayHours->is_closed)
                <span>Đã đóng cửa</span> · Hôm nay nghỉ
            @elseif($isOpen)
                <span>Đang mở cửa</span> · {{ $todayHours->formatted_hours }}
            @else
                <span>Đã đóng cửa</span> · Mở cửa {{ $todayHours->formatted_hours }}
            @endif
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <!-- Newsletter Section -->
            <div class="newsletter-section">
                <div class="newsletter-content">
                    <h3><i class="fas fa-envelope"></i> Đăng ký nhận tin khuyến mãi</h3>
                    <p>Nhận thông tin ưu đãi và tin tức mới nhất từ Mèo Đen Coffee</p>
                </div>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="newsletter-form">
                    @csrf
                    <input type="email" name="email" placeholder="Nhập email của bạn..." required>
                    <button type="submit"><i class="fas fa-paper-plane"></i></button>
                </form>
                @if(session('newsletter_success'))
                <p class="newsletter-success"><i class="fas fa-check-circle"></i> {{ session('newsletter_success') }}</p>
                @endif
            </div>
            
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="footer-logo">
                        @if(!empty($settings['site_logo']))
                            <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="{{ $settings['site_name'] ?? 'Mèo Đen Coffee' }}" class="logo-image">
                        @else
                            <span class="logo-icon">🐱</span>
                            <span class="logo-text">{{ $settings['site_name'] ?? 'Mèo Đen Coffee' }}</span>
                        @endif
                    </div>
                    <p class="footer-slogan">{{ $settings['site_slogan'] ?? 'Nơi hội tụ của những tâm hồn yêu cà phê' }}</p>
                    
                    <!-- Opening Hours -->
                    <div class="opening-hours">
                        <h5><i class="fas fa-clock"></i> Giờ mở cửa</h5>
                        @php
                            $openingHours = \App\Models\OpeningHour::orderBy('day_of_week')->get();
                        @endphp
                        @if($openingHours->count() > 0)
                        <ul>
                            @foreach($openingHours as $hour)
                            <li>
                                <span>{{ $hour->day_name }}</span>
                                <span>{{ $hour->formatted_hours }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @else
                        <p>{{ $settings['working_hours'] ?? 'Thứ 2 - CN: 7:00 - 22:00' }}</p>
                        @endif
                    </div>
                </div>
                
                <div class="footer-col">
                    <h4>Liên hệ</h4>
                    <ul class="footer-contact">
                        <li><i class="fas fa-map-marker-alt"></i> {{ $settings['site_address'] ?? '77 Ng. 27 Đ. Đại Cồ Việt, Hà Nội' }}</li>
                        <li><i class="fas fa-phone"></i> <a href="tel:{{ $settings['site_phone'] ?? '' }}">{{ $settings['site_phone'] ?? '' }}</a></li>
                        <li><i class="fas fa-envelope"></i> <a href="mailto:{{ $settings['site_email'] ?? '' }}">{{ $settings['site_email'] ?? '' }}</a></li>
                    </ul>
                    
                    <h4 class="mt-3">Theo dõi chúng tôi</h4>
                    <div class="social-links">
                        @if(!empty($settings['site_facebook']))
                        <a href="{{ $settings['site_facebook'] }}" target="_blank" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        @endif
                        @if(!empty($settings['site_instagram']))
                        <a href="{{ $settings['site_instagram'] }}" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                        @endif
                        <a href="#" target="_blank" title="TikTok"><i class="fab fa-tiktok"></i></a>
                        <a href="#" target="_blank" title="YouTube"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="footer-col footer-map">
                    <h4><i class="fas fa-map"></i> Bản đồ</h4>
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.5063440895!2d105.84358831476278!3d21.00583808600938!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3135ac76b7c3a03f%3A0x9c9b9b5b5b5b5b5b!2s77%20Ng.%2027%20%C4%90.%20%C4%90%E1%BA%A1i%20C%E1%BB%93%20Vi%E1%BB%87t%2C%20B%C3%A1ch%20Khoa%2C%20Hai%20B%C3%A0%20Tr%C6%B0ng%2C%20H%C3%A0%20N%E1%BB%99i!5e0!3m2!1svi!2s!4v1704000000000!5m2!1svi!2s"
                            width="100%" 
                            height="200" 
                            style="border:0; border-radius: 10px;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Mèo Đen Coffee. All rights reserved.</p>
                <p class="hotline">
                    <i class="fas fa-phone-alt"></i> Hotline: <a href="tel:{{ $settings['site_phone'] ?? '0909123456' }}">{{ $settings['site_phone'] ?? '0909 123 456' }}</a>
                </p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('navToggle').addEventListener('click', function() {
            document.getElementById('navMenu').classList.toggle('active');
        });
        
        // Dark mode toggle
        const themeToggle = document.getElementById('themeToggle');
        const html = document.documentElement;
        
        // Check saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        html.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
        
        themeToggle.addEventListener('click', function() {
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        });
        
        function updateThemeIcon(theme) {
            const icon = themeToggle.querySelector('i');
            icon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
        }
    </script>
    
    @stack('scripts')
</body>
</html>
