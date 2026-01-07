@extends('layouts.client')

@section('title', $category->name . ' - Menu')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>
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
            {{ $category->name }}
        </h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('menu.index') }}">Menu</a>
            <span>/</span>
            <span>{{ $category->name }}</span>
        </nav>
    </div>
</section>

<!-- Category Description -->
@if($category->description)
<section class="category-intro">
    <div class="container">
        <p class="category-description">{{ $category->description }}</p>
    </div>
</section>
@endif

<!-- Menu Grid -->
<section class="menu-category-page">
    <div class="container">
        <div class="menu-grid">
            @forelse($menus as $menu)
            <div class="menu-card">
                <div class="menu-image">
                    <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" onerror="this.src='https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400'">
                    @if($menu->is_featured)
                    <span class="badge featured">Nổi bật</span>
                    @endif
                </div>
                <div class="menu-info">
                    <h3>{{ $menu->name }}</h3>
                    <p>{{ Str::limit($menu->description, 100) }}</p>
                    <div class="menu-price">{{ $menu->formatted_price }}</div>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-coffee"></i>
                <p>Hiện tại chưa có sản phẩm nào trong danh mục này.</p>
                <a href="{{ route('menu.index') }}" class="btn">Xem tất cả Menu</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($menus->hasPages())
        <div class="pagination-wrapper">
            {{ $menus->links() }}
        </div>
        @endif
    </div>
</section>

<!-- Other Categories -->
<section class="other-categories">
    <div class="container">
        <h2 class="section-title">Danh mục khác</h2>
        <div class="category-grid">
            @foreach($categories as $cat)
                @if($cat->id !== $category->id)
                <a href="{{ route('menu.category', $cat->slug) }}" class="category-card">
                    <div class="category-icon">
                        @switch($cat->slug)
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
                    <h3>{{ $cat->name }}</h3>
                    <p class="item-count">{{ $cat->menus->count() }} món</p>
                </a>
                @endif
            @endforeach
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.category-intro {
    padding: 30px 0;
    background: #f9f6f2;
}

.category-description {
    text-align: center;
    font-size: 1.1rem;
    color: #666;
    max-width: 800px;
    margin: 0 auto;
    line-height: 1.8;
}

.menu-category-page {
    padding: 60px 0;
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 20px;
}

.empty-state i {
    font-size: 5rem;
    color: #ddd;
    margin-bottom: 20px;
}

.empty-state p {
    font-size: 1.2rem;
    color: #999;
    margin-bottom: 30px;
}

.pagination-wrapper {
    margin-top: 40px;
    display: flex;
    justify-content: center;
}

.other-categories {
    padding: 60px 0;
    background: #f9f6f2;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: 20px;
    margin-top: 30px;
}

.category-card {
    background: white;
    padding: 30px 20px;
    text-align: center;
    border-radius: 10px;
    transition: all 0.3s ease;
    text-decoration: none;
    color: inherit;
    border: 2px solid transparent;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border-color: var(--accent-color);
}

.category-icon {
    width: 70px;
    height: 70px;
    background: var(--secondary-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    transition: all 0.3s ease;
}

.category-card:hover .category-icon {
    background: var(--primary-color);
    transform: scale(1.1);
}

.category-icon i {
    font-size: 2rem;
    color: white;
}

.category-card h3 {
    font-size: 1.2rem;
    margin-bottom: 5px;
    color: var(--primary-color);
}

.item-count {
    color: #999;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .category-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
</style>
@endpush
