@extends('layouts.admin')

@section('title', 'Sửa banner')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Sửa banner</h1>
    <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Tiêu đề <span class="required">*</span></label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $banner->title) }}" required>
                @error('title')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Mô tả</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $banner->description) }}</textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="image">Hình ảnh</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <small class="text-muted">Kích thước đề xuất: 1920x600 pixels</small>
                    @if($banner->image)
                    <div class="current-image">
                        <small>Ảnh hiện tại:</small>
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" style="max-width: 200px;">
                    </div>
                    @endif
                </div>
                
                <div class="form-group col-md-3">
                    <label for="link">Đường dẫn</label>
                    <input type="text" id="link" name="link" class="form-control" value="{{ old('link', $banner->link) }}" placeholder="/menu">
                </div>
                
                <div class="form-group col-md-3">
                    <label for="sort_order">Thứ tự hiển thị</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control" value="{{ old('sort_order', $banner->sort_order) }}" min="0">
                </div>
            </div>
            
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }}>
                <label for="is_active">Hiển thị trên website</label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật banner
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
