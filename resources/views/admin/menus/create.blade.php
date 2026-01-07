@extends('layouts.admin')

@section('title', 'Thêm món mới')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-plus"></i> Thêm món mới</h1>
    <a href="{{ route('admin.menus.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.menus.store') }}" method="POST" enctype="multipart/form-data" id="createMenuForm">
            @csrf
            
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="name">Tên món <span class="required">*</span></label>
                    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group col-md-4">
                    <label for="category_id">Danh mục</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="price">Giá (VNĐ) <span class="required">*</span></label>
                    <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', 0) }}" min="0" required>
                    @error('price')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group col-md-4">
                    <label for="sort_order">Thứ tự hiển thị</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                </div>
                
                <div class="form-group col-md-4">
                    <label for="image">Hình ảnh</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(this)">
                    <div id="image-preview" class="mt-2" style="display:none;">
                        <img id="preview" src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                    </div>
                </div>
            </div>
            
            <div class="form-check-group">
                <div class="form-check">
                    <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <label for="is_active">Hiển thị trên website</label>
                </div>
                
                <div class="form-check">
                    <input type="checkbox" id="is_featured" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}>
                    <label for="is_featured">Món nổi bật</label>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Lưu món
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Ngăn chặn submit nhiều lần - CODE ĐƠN GIẢN
(function() {
    const form = document.getElementById('createMenuForm');
    const submitBtn = document.getElementById('submitBtn');
    let isSubmitted = false;
    
    if (form && submitBtn) {
        form.onsubmit = function() {
            if (isSubmitted) {
                return false;
            }
            isSubmitted = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang lưu...';
            return true;
        };
    }
})();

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
