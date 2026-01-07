@extends('layouts.admin')

@section('title', isset($recruitment) ? 'Chỉnh sửa tin tuyển dụng' : 'Thêm tin tuyển dụng')

@section('content')
<div class="content-header">
    <h1>
        <i class="fas fa-briefcase"></i> 
        {{ isset($recruitment) ? 'Chỉnh sửa tin tuyển dụng' : 'Thêm tin tuyển dụng' }}
    </h1>
</div>

<div class="content-body">
    <form action="{{ isset($recruitment) ? route('admin.recruitments.update', $recruitment) : route('admin.recruitments.store') }}" method="POST">
        @csrf
        @if(isset($recruitment))
            @method('PUT')
        @endif

        <div class="card">
            <div class="card-header">
                <h5>Thông tin tuyển dụng</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="title">Tiêu đề *</label>
                            <input type="text" id="title" name="title" class="form-control" value="{{ old('title', $recruitment->title ?? '') }}" required>
                            @error('title')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="position">Vị trí *</label>
                            <input type="text" id="position" name="position" class="form-control" value="{{ old('position', $recruitment->position ?? '') }}" required>
                            @error('position')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="location">Địa điểm *</label>
                            <input type="text" id="location" name="location" class="form-control" value="{{ old('location', $recruitment->location ?? '') }}" required>
                            @error('location')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="salary_range">Mức lương</label>
                            <input type="text" id="salary_range" name="salary_range" class="form-control" value="{{ old('salary_range', $recruitment->salary_range ?? '') }}" placeholder="VD: 10-15 triệu">
                            @error('salary_range')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="employment_type">Loại công việc *</label>
                            <select id="employment_type" name="employment_type" class="form-control" required>
                                <option value="full-time" {{ old('employment_type', $recruitment->employment_type ?? '') == 'full-time' ? 'selected' : '' }}>Toàn thời gian</option>
                                <option value="part-time" {{ old('employment_type', $recruitment->employment_type ?? '') == 'part-time' ? 'selected' : '' }}>Bán thời gian</option>
                                <option value="contract" {{ old('employment_type', $recruitment->employment_type ?? '') == 'contract' ? 'selected' : '' }}>Hợp đồng</option>
                                <option value="internship" {{ old('employment_type', $recruitment->employment_type ?? '') == 'internship' ? 'selected' : '' }}>Thực tập</option>
                            </select>
                            @error('employment_type')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="quantity">Số lượng *</label>
                            <input type="number" id="quantity" name="quantity" class="form-control" value="{{ old('quantity', $recruitment->quantity ?? 1) }}" min="1" required>
                            @error('quantity')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="deadline">Hạn nộp hồ sơ *</label>
                            <input type="date" id="deadline" name="deadline" class="form-control" value="{{ old('deadline', isset($recruitment) ? $recruitment->deadline->format('Y-m-d') : '') }}" required>
                            @error('deadline')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Mô tả công việc *</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required>{{ old('description', $recruitment->description ?? '') }}</textarea>
                    @error('description')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="requirements">Yêu cầu *</label>
                    <textarea id="requirements" name="requirements" class="form-control" rows="5" required>{{ old('requirements', $recruitment->requirements ?? '') }}</textarea>
                    @error('requirements')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="benefits">Quyền lợi</label>
                    <textarea id="benefits" name="benefits" class="form-control" rows="5">{{ old('benefits', $recruitment->benefits ?? '') }}</textarea>
                    @error('benefits')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $recruitment->is_active ?? true) ? 'checked' : '' }}>
                        Hiển thị
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> {{ isset($recruitment) ? 'Cập nhật' : 'Tạo mới' }}
            </button>
            <a href="{{ route('admin.recruitments.index') }}" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Quay lại
            </a>
        </div>
    </form>
</div>
@endsection
