@extends('layouts.admin')

@section('title', 'Thêm banner')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-plus"></i> Thêm banner</h1>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="title">Tiêu đề <span class="required">*</span></label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                @error('title')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="image">Hình ảnh <span class="required">*</span></label>
                    <input type="file" id="image" name="image" class="form-control @error('image') is-invalid @enderror" accept="image/*" required>
                    @error('image')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                    <small class="text-muted">Kích thước đề xuất: 1920x600 pixels</small>
                </div>
                
                <div class="form-group col-md-3">
                    <label for="link">Đường dẫn</label>
                    <input type="text" id="link" name="link" class="form-control" value="{{ old('link') }}" placeholder="/menu">
                </div>
                
                <div class="form-group col-md-3">
                    <label for="sort_order">Thứ tự hiển thị</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', 0) }}" min="0">
                </div>
            </div>
            
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                <label for="is_active">Hiển thị trên website</label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Lưu banner
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
