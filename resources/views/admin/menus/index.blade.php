@extends('layouts.admin')

@section('title', 'Quản lý Menu')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-coffee"></i> Quản lý Menu</h1>
    <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm món mới
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="80">Hình ảnh</th>
                        <th>Tên món</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th width="100">Nổi bật</th>
                        <th width="100">Trạng thái</th>
                        <th width="150">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                    <tr>
                        <td>
                            <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="table-img" onerror="this.src='https://via.placeholder.com/60'">
                        </td>
                        <td>
                            <strong>{{ $menu->name }}</strong>
                            <br><small class="text-muted">{{ Str::limit($menu->description, 50) }}</small>
                        </td>
                        <td>{{ $menu->category->name ?? 'Không có' }}</td>
                        <td>{{ $menu->formatted_price }}</td>
                        <td>
                            @if($menu->is_featured)
                            <span class="badge badge-warning">Nổi bật</span>
                            @else
                            <span class="badge badge-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            @if($menu->is_active)
                            <span class="badge badge-success">Hiển thị</span>
                            @else
                            <span class="badge badge-secondary">Ẩn</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-sm btn-warning" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa món này?')">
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
                        <td colspan="7" class="text-center">Chưa có món nào trong menu.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $menus->links() }}
    </div>
</div>
@endsection
