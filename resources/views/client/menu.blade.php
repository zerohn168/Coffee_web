@extends('layouts.client')

@section('title', 'Menu')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-coffee"></i> Menu</h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <span>Menu</span>
        </nav>
    </div>
</section>

<!-- Menu Content -->
<section class="menu-page">
    <div class="container">
        @foreach($categories as $category)
        @if($category->menus->count() > 0)
        <div class="menu-category" id="{{ $category->slug }}">
            <h2 class="category-title">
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
            </h2>
            @if($category->description)
            <p class="category-desc">{{ $category->description }}</p>
            @endif
            
            <div class="menu-grid">
                @foreach($category->menus as $menu)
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
                        <div class="menu-footer">
                            <div class="menu-price">{{ $menu->formatted_price }}</div>
                            <button class="btn-view-detail" data-menu-id="{{ $menu->id }}">
                                <i class="fas fa-eye"></i> Xem chi tiết
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @endforeach
    </div>
</section>

<!-- Category Nav (Sticky) -->
<nav class="category-nav">
    <div class="container">
        <ul>
            @foreach($categories as $category)
            @if($category->menus->count() > 0)
            <li><a href="#{{ $category->slug }}">{{ $category->name }}</a></li>
            @endif
            @endforeach
        </ul>
    </div>
</nav>
@endsection

<!-- Modal Chi tiết sản phẩm -->
<div id="menuModal" class="modal">
    <div class="modal-content">
        <span class="modal-close">&times;</span>
        <div class="modal-body">
            <div class="modal-image">
                <img id="modal-img" src="" alt="">
            </div>
            <div class="modal-info">
                <h2 id="modal-name"></h2>
                <p class="modal-category"><i class="fas fa-tag"></i> <span id="modal-category"></span></p>
                <p class="modal-description" id="modal-description"></p>
                <div class="modal-price" id="modal-price"></div>
                <div class="modal-meta">
                    <span id="modal-featured"></span>
                    <span><i class="far fa-eye"></i> <span id="modal-views"></span> lượt xem</span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Smooth scroll to category
    document.querySelectorAll('.category-nav a').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Modal functionality
    const modal = document.getElementById('menuModal');
    const modalClose = document.querySelector('.modal-close');
    const viewDetailBtns = document.querySelectorAll('.btn-view-detail');

    // Mở modal khi click nút Xem chi tiết
    viewDetailBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const menuId = this.getAttribute('data-menu-id');
            loadMenuDetail(menuId);
        });
    });

    // Đóng modal
    modalClose.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    window.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Load chi tiết món và tăng lượt xem
    function loadMenuDetail(menuId) {
        fetch(`/api/menu/${menuId}/detail`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const menu = data.data;
                    
                    // Cập nhật nội dung modal
                    document.getElementById('modal-img').src = menu.image_url;
                    document.getElementById('modal-img').alt = menu.name;
                    document.getElementById('modal-name').textContent = menu.name;
                    document.getElementById('modal-category').textContent = menu.category;
                    document.getElementById('modal-description').textContent = menu.description || 'Chưa có mô tả chi tiết.';
                    document.getElementById('modal-price').textContent = menu.formatted_price;
                    document.getElementById('modal-views').textContent = menu.views;
                    
                    const featuredSpan = document.getElementById('modal-featured');
                    if (menu.is_featured) {
                        featuredSpan.innerHTML = '<i class="fas fa-star"></i> Món nổi bật';
                        featuredSpan.style.display = 'inline-block';
                    } else {
                        featuredSpan.style.display = 'none';
                    }
                    
                    // Hiển thị modal
                    modal.style.display = 'block';
                }
            })
            .catch(error => {
                console.error('Error loading menu detail:', error);
                alert('Không thể tải thông tin món. Vui lòng thử lại!');
            });
    }
</script>
@endpush
