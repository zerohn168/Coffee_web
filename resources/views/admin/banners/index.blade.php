@extends('layouts.admin')

@section('title', 'Quản lý Banner')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-images"></i> Quản lý Banner</h1>
    <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm banner
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="120">Hình ảnh</th>
                        <th>Tiêu đề</th>
                        <th>Mô tả</th>
                        <th width="80">Thứ tự</th>
                        <th width="100">Trạng thái</th>
                        <th width="150">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($banners as $banner)
                    <tr>
                        <td>
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="table-img-large" onerror="this.src='https://via.placeholder.com/100x50'">
                        </td>
                        <td><strong>{{ $banner->title }}</strong></td>
                        <td>{{ Str::limit($banner->description, 60) }}</td>
                        <td>{{ $banner->sort_order }}</td>
                        <td>
                            @if($banner->is_active)
                            <span class="badge badge-success">Hiển thị</span>
                            @else
                            <span class="badge badge-secondary">Ẩn</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-warning" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa banner này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Chưa có banner nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $banners->links() }}
    </div>
</div>
@endsection
