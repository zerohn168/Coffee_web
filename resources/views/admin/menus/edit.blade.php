@extends('layouts.admin')

@section('title', 'Sửa món')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Sửa món</h1>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.menus.update', $menu) }}" method="POST" enctype="multipart/form-data" id="menuForm">
            @csrf
            @method('PUT')
            
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="name">Tên món <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $menu->name) }}" required>
                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group col-md-4">
                    <label for="category_id">Danh mục</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $menu->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $menu->description) }}</textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="price">Giá (VNĐ) <span class="required">*</span></label>
                    <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $menu->price) }}" min="0" required>
                    @error('price')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group col-md-4">
                    <label for="sort_order">Thứ tự hiển thị</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $menu->sort_order) }}" min="0">
                </div>
                
                <div class="form-group col-md-4">
                    <label for="image">Hình ảnh</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                    @if($menu->image)
                    <div class="current-image mt-2">
                        <small class="text-muted">Ảnh hiện tại:</small>
                        <div>
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" style="max-width: 200px; max-height: 200px; border-radius: 8px; margin-top: 5px;">
                        </div>
                    </div>
                    @endif
                    <div id="image-preview" class="mt-2" style="display:none;">
                        <small class="text-muted">Ảnh mới:</small>
                        <div>
                            <img id="preview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px; margin-top: 5px;">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-check-group">
                <div class="form-check">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $menu->is_active) ? 'checked' : '' }}>
                    <label for="is_active">Hiển thị trên website</label>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured', $menu->is_featured) ? 'checked' : '' }}>
                    <label for="is_featured">Món nổi bật</label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Cập nhật món
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// TỰ ĐỘNG REFRESH CSRF TOKEN - Khắc phục lỗi 419 Page Expired
function refreshCsrfToken() {
    fetch('{{ route("admin.dashboard") }}', {
        method: 'GET',
        credentials: 'same-origin'
    })
    .then(response => response.text())
    .then(html => {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newToken = doc.querySelector('meta[name="csrf-token"]');
        if (newToken) {
            const oldToken = document.querySelector('input[name="_token"]');
            if (oldToken) {
                oldToken.value = newToken.getAttribute('content');
                console.log('CSRF token đã được refresh!');
            }
            const metaToken = document.querySelector('meta[name="csrf-token"]');
            if (metaToken) {
                metaToken.setAttribute('content', newToken.getAttribute('content'));
            }
        }
    })
    .catch(err => console.log('Không thể refresh CSRF token:', err));
}

// Refresh CSRF token mỗi 10 phút
setInterval(refreshCsrfToken, 600000);

// Refresh khi quay lại trang
document.addEventListener('visibilitychange', function() {
    if (!document.hidden) {
        refreshCsrfToken();
    }
});

// Ngăn chặn submit nhiều lần - CƯỜNG HÓA
const menuForm = document.getElementById('menuForm');
const submitBtn = document.getElementById('submitBtn');
let isSubmitting = false;
let submitCount = 0;

// Bắt sự kiện submit
menuForm.addEventListener('submit', function(e) {
    // Nếu đã submit rồi thì chặn
    if (isSubmitting) {
        e.preventDefault();
        e.stopImmediatePropagation();
        console.log('Form đã được submit, chặn submit lần nữa!');
        return false;
    }
    
    // Đếm số lần submit
    submitCount++;
    if (submitCount > 1) {
        e.preventDefault();
        e.stopImmediatePropagation();
        console.log('Đã submit ' + submitCount + ' lần, chặn!');
        return false;
    }
    
    // Đánh dấu đang submit
    isSubmitting = true;
    
    // Disable nút và thay đổi text
    submitBtn.disabled = true;
    submitBtn.style.pointerEvents = 'none';
    submitBtn.style.opacity = '0.6';
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang cập nhật...';
    
    // Disable toàn bộ form
    const formElements = menuForm.elements;
    for (let i = 0; i < formElements.length; i++) {
        formElements[i].disabled = true;
    }
    
    console.log('Form đang được submit lần đầu...');
}, { once: false });

// Chặn click nhiều lần vào nút submit
submitBtn.addEventListener('click', function(e) {
    if (isSubmitting) {
        e.preventDefault();
        e.stopImmediatePropagation();
        return false;
    }
}, { capture: true });

// Preview ảnh
function previewImage(input) {
    const preview = document.getElementById('preview');
    const previewContainer = document.getElementById('image-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            previewContainer.style.display = 'block';
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        previewContainer.style.display = 'none';
    }
}
</script>
@endsection
