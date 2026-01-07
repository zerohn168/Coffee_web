@extends('layouts.client')

@section('title', 'Tìm kiếm: ' . ($query ?? 'Menu'))

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-search"></i> Tìm kiếm</h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <span>Tìm kiếm{{ $query ? ': ' . $query : '' }}</span>
        </nav>
    </div>
</section>

<!-- Search Content -->
<section class="search-page">
    <div class="container">
        <div class="search-wrapper">
            <!-- Sidebar Filter -->
            <aside class="search-sidebar">
                <form action="{{ route('search') }}" method="GET" class="filter-form">
                    <!-- Search Input -->
                    <div class="filter-group">
                        <label><i class="fas fa-search"></i> Từ khóa</label>
                        <input type="text" name="q" value="{{ $query }}" placeholder="Tìm kiếm đồ uống...">
                    </div>

                    <!-- Category Filter -->
                    <div class="filter-group">
                        <label><i class="fas fa-list"></i> Danh mục</label>
                        <select name="category">
                            <option value="">Tất cả danh mục</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $category == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Filter -->
                    <div class="filter-group">
                        <label><i class="fas fa-tag"></i> Khoảng giá</label>
                        <div class="price-inputs">
                            <input type="number" name="min_price" value="{{ $minPrice }}" placeholder="Từ" min="0">
                            <span>-</span>
                            <input type="number" name="max_price" value="{{ $maxPrice }}" placeholder="Đến" min="0">
                        </div>
                    </div>

                    <!-- Sort -->
                    <div class="filter-group">
                        <label><i class="fas fa-sort"></i> Sắp xếp</label>
                        <select name="sort">
                            <option value="name" {{ $sort == 'name' ? 'selected' : '' }}>Tên A-Z</option>
                            <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                            <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                            <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-filter"></i> Lọc
                    </button>

                    <a href="{{ route('search') }}" class="btn btn-outline btn-block">
                        <i class="fas fa-redo"></i> Xóa bộ lọc
                    </a>
                </form>
            </aside>

            <!-- Search Results -->
            <div class="search-results">
                <div class="results-header">
                    <p>Tìm thấy <strong>{{ $menus->total() }}</strong> kết quả</p>
                </div>

                @if($menus->count() > 0)
                <div class="menu-grid">
                    @foreach($menus as $menu)
                    <div class="menu-card">
                        <div class="menu-image">
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" onerror="this.src='https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=400'">
                            @if($menu->is_featured)
                            <span class="badge featured">Nổi bật</span>
                            @endif
                        </div>
                        <div class="menu-info">
                            <span class="menu-category">{{ $menu->category->name ?? 'Chưa phân loại' }}</span>
                            <h3>{{ $menu->name }}</h3>
                            <p>{{ Str::limit($menu->description, 60) }}</p>
                            <div class="menu-price">{{ $menu->formatted_price }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $menus->links() }}
                </div>
                @else
                <div class="empty-state">
                    <i class="fas fa-search"></i>
                    <p>Không tìm thấy kết quả phù hợp.</p>
                    <a href="{{ route('menu.index') }}" class="btn">Xem tất cả Menu</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.search-page {
    padding: 60px 0;
}

.search-wrapper {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 40px;
}

.search-sidebar {
    background: #f9f6f2;
    padding: 25px;
    border-radius: 15px;
    height: fit-content;
    position: sticky;
    top: 100px;
}

.filter-form .filter-group {
    margin-bottom: 20px;
}

.filter-form label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--primary-color);
}

.filter-form input,
.filter-form select {
    width: 100%;
    padding: 12px 15px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: border-color 0.3s;
}

.filter-form input:focus,
.filter-form select:focus {
    outline: none;
    border-color: var(--primary-color);
}

.price-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
}

.price-inputs input {
    flex: 1;
}

.price-inputs span {
    color: #999;
}

.btn-block {
    width: 100%;
    margin-top: 10px;
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
}

.btn-outline:hover {
    background: var(--primary-color);
    color: white;
}

.results-header {
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #eee;
}

.results-header p {
    color: #666;
}

.menu-category {
    font-size: 0.85rem;
    color: var(--accent-color);
    font-weight: 500;
}

@media (max-width: 992px) {
    .search-wrapper {
        grid-template-columns: 1fr;
    }
    
    .search-sidebar {
        position: static;
    }
}
</style>
@endpush
