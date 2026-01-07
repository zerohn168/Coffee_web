@extends('layouts.admin')

@section('title', isset($tag) ? 'Chỉnh sửa Tag' : 'Thêm Tag')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-tags"></i> {{ isset($tag) ? 'Chỉnh sửa Tag' : 'Thêm Tag' }}</h1>
</div>

<div class="content-body">
    <form action="{{ isset($tag) ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" method="POST">
        @csrf
        @if(isset($tag))
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Tên Tag *</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $tag->name ?? '') }}" required>
                    @error('name')<span class="text-danger">{{ $message }}</span>@enderror
                    <small class="text-muted">Slug sẽ tự động tạo từ tên</small>
                </div>

                <div class="form-group">
                    <label for="description">Mô tả</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $tag->description ?? '') }}</textarea>
                    @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> {{ isset($tag) ? 'Cập nhật' : 'Tạo mới' }}
            </button>
            <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
