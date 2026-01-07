@extends('layouts.client')

@section('title', 'Trang chủ')

@section('content')
<!-- Hero Banner Slider -->
<section class="hero-slider">
    <div class="slider-container">
        @forelse($banners as $index => $banner)
        <div class="slide {{ $index === 0 ? 'active' : '' }}" style="background-image: url('{{ $banner->image_url }}');">
            <div class="slide-overlay"></div>
            <div class="slide-content">
                <h1>{{ $banner->title }}</h1>
                <p>{{ $banner->description }}</p>
                @if($banner->link)
                <a href="{{ $banner->link }}" class="btn btn-primary">Xem thêm</a>
                @endif
            </div>
        </div>
        @empty
        <div class="slide active" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
            <div class="slide-content">
                <h1><span class="cat-icon">🐱</span> Mèo Đen Coffee</h1>
                <p>{{ $settings['site_slogan'] ?? 'Nơi hội tụ của những tâm hồn yêu cà phê' }}</p>
                <a href="{{ route('menu') }}" class="btn btn-primary">Xem Menu</a>
            </div>
        </div>
        @endforelse
    </div>
    
    @if($banners->count() > 1)
    <div class="slider-nav">
        <button class="prev-btn"><i class="fas fa-chevron-left"></i></button>
        <button class="next-btn"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="slider-dots">
        @foreach($banners as $index => $banner)
        <span class="dot {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}"></span>
        @endforeach
    </div>
    @endif
</section>

<!-- Welcome Section -->
<section class="welcome-section">
    <div class="container">
        <div class="welcome-content">
            <div class="welcome-text">
                <h2 class="section-title">
                    <span class="cat-icon">🐱</span> Chào mừng đến Mèo Đen Coffee
                </h2>
                <p>Mèo Đen Coffee là nơi bạn có thể thưởng thức những ly cà phê thơm ngon nhất, được pha chế từ những hạt cà phê chọn lọc kỹ càng. Không gian ấm cúng, yên tĩnh - lý tưởng cho những buổi gặp gỡ bạn bè hay làm việc.</p>
                <div class="welcome-buttons">
                    <a href="{{ route('menu') }}" class="btn btn-primary">
                        <i class="fas fa-coffee"></i> Xem Menu
                    </a>
                    <a href="{{ route('news') }}" class="btn btn-outline">
                        <i class="fas fa-newspaper"></i> Tin tức
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline">
                        <i class="fas fa-phone"></i> Liên hệ
                    </a>
                </div>
            </div>
            <div class="welcome-image">
                <img src="{{ asset('images/coffee-welcome.jpg') }}" alt="Mèo Đen Coffee" onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600'">
            </div>
        </div>
    </div>
</section>

<!-- Featured Menu -->
<section class="featured-menu">
    <div class="container">
        <h2 class="section-title text-center">
            <i class="fas fa-star"></i> Món nổi bật
        </h2>
        <p class="section-subtitle text-center">Những món được yêu thích nhất tại Mèo Đen Coffee</p>
        
        <div class="menu-grid">
            @foreach($featuredMenus as $menu)
            <div class="menu-card">
                <div class="menu-image">
                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" onerror="this.src='https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400'">
                    @if($menu->is_featured)
                    <span class="badge featured">Nổi bật</span>
                    @endif
                </div>
                <div class="menu-info">
                    <h3>{{ $menu->name }}</h3>
                    <p>{{ Str::limit($menu->description, 80) }}</p>
                    <div class="menu-price">{{ $menu->formatted_price }}</div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('menu') }}" class="btn btn-primary">Xem tất cả menu</a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title text-center">
            <i class="fas fa-list"></i> Danh mục
        </h2>
        
        <div class="categories-grid">
            @foreach($categories as $category)
            <a href="{{ route('menu.category', $category->slug) }}" class="category-card">
                <div class="category-icon">
                    @switch($category->slug)
                        @case('ca-phe')
                            <i class="fas fa-coffee"></i>
                            @break
                        @case('tra')
                            <i class="fas fa-leaf"></i>
                            @break
                        @case('sinh-to')
                            <i class="fas fa-blender"></i>
                            @break
                        @case('nuoc-ep')
                            <i class="fas fa-glass-whiskey"></i>
                            @break
                        @case('banh-ngot')
                            <i class="fas fa-cookie-bite"></i>
                            @break
                        @default
                            <i class="fas fa-utensils"></i>
                    @endswitch
                </div>
                <h3>{{ $category->name }}</h3>
                <span class="count">{{ $category->activeMenus->count() }} món</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Latest News -->
<section class="latest-news">
    <div class="container">
        <h2 class="section-title text-center">
            <i class="fas fa-newspaper"></i> Tin tức mới nhất
        </h2>
        
        <div class="news-grid">
            @foreach($latestNews as $news)
            <div class="news-card">
                <div class="news-image">
                    <img src="{{ $news->image_url }}" alt="{{ $news->title }}" onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400'">
                </div>
                <div class="news-content">
                    <span class="news-date"><i class="far fa-calendar-alt"></i> {{ $news->formatted_date }}</span>
                    <h3><a href="{{ route('news.show', $news->slug) }}">{{ $news->title }}</a></h3>
                    <p>{{ Str::limit($news->excerpt, 100) }}</p>
                    <a href="{{ route('news.show', $news->slug) }}" class="read-more">Đọc thêm <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('news') }}" class="btn btn-outline">Xem tất cả tin tức</a>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="reviews-section">
    <div class="container">
        <h2 class="section-title text-center">
            <i class="fas fa-star"></i> Đánh giá từ khách hàng
        </h2>
        <p class="section-subtitle text-center">Cảm nhận của khách hàng về Mèo Đen Coffee</p>
        
        @if(isset($reviews) && $reviews->count() > 0)
        <div class="reviews-slider">
            @foreach($reviews as $review)
            <div class="review-card">
                <div class="review-stars">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating)
                        <i class="fas fa-star"></i>
                        @else
                        <i class="far fa-star"></i>
                        @endif
                    @endfor
                </div>
                <p class="review-content">"{{ $review->content }}"</p>
                <div class="review-author">
                    <div class="author-avatar">{{ strtoupper(substr($review->name, 0, 1)) }}</div>
                    <span class="author-name">{{ $review->name }}</span>
                </div>
            </div>
            @endforeach
        </div>
        @endif
        
        <!-- Review Form -->
        <div class="review-form-wrapper">
            <h3><i class="fas fa-pen"></i> Gửi đánh giá của bạn</h3>
            
            @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
            @endif
            
            <form action="{{ route('reviews.store') }}" method="POST" class="review-form">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Họ tên *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')<span class="error">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email (không bắt buộc)</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}">
                        @error('email')<span class="error">{{ $message }}</span>@enderror
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Đánh giá *</label>
                    <div class="star-rating">
                        @for($i = 5; $i >= 1; $i--)
                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} required>
                        <label for="star{{ $i }}" title="{{ $i }} sao">★</label>
                        @endfor
                    </div>
                    @error('rating')<span class="error">{{ $message }}</span>@enderror
                </div>
                
                <div class="form-group">
                    <label for="content">Nội dung đánh giá *</label>
                    <textarea id="content" name="content" rows="4" required placeholder="Chia sẻ trải nghiệm của bạn tại Mèo Đen Coffee...">{{ old('content') }}</textarea>
                    @error('content')<span class="error">{{ $message }}</span>@enderror
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Gửi đánh giá
                </button>
            </form>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Simple slider
    document.addEventListener('DOMContentLoaded', function() {
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.dot');
        const prevBtn = document.querySelector('.prev-btn');
        const nextBtn = document.querySelector('.next-btn');
        let currentSlide = 0;
        
        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                if (dots[i]) dots[i].classList.remove('active');
            });
            
            currentSlide = (index + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
            if (dots[currentSlide]) dots[currentSlide].classList.add('active');
        }
        
        if (prevBtn) {
            prevBtn.addEventListener('click', () => showSlide(currentSlide - 1));
        }
        if (nextBtn) {
            nextBtn.addEventListener('click', () => showSlide(currentSlide + 1));
        }
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });
        
        // Auto slide
        if (slides.length > 1) {
            setInterval(() => showSlide(currentSlide + 1), 5000);
        }
    });
</script>
@endpush
