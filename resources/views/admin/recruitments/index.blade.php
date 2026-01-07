@extends('layouts.admin')

@section('title', 'Quản lý tuyển dụng')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-briefcase"></i> Quản lý tuyển dụng</h1>
    <a href="{{ route('admin.recruitments.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm tin tuyển dụng
    </a>
</div>

<div class="content-body">
    @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Tiêu đề</th>
                    <th>Vị trí</th>
                    <th>Địa điểm</th>
                    <th>Số lượng</th>
                    <th>Hạn nộp</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recruitments as $recruitment)
                <tr>
                    <td><strong>{{ $recruitment->title }}</strong></td>
                    <td>{{ $recruitment->position }}</td>
                    <td>{{ $recruitment->location }}</td>
                    <td>{{ $recruitment->quantity }}</td>
                    <td>
                        {{ $recruitment->formatted_deadline }}
                        @if($recruitment->is_expired)
                        <span class="badge badge-danger">Hết hạn</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $recruitment->is_active ? 'success' : 'secondary' }}">
                            {{ $recruitment->is_active ? 'Hoạt động' : 'Tạm ẩn' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.recruitments.edit', $recruitment) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.recruitments.destroy', $recruitment) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4">Chưa có tin tuyển dụng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $recruitments->links() }}
    </div>
</div>
@endsection
