@extends('layouts.admin')

@section('title', 'Quản lý đánh giá')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-star"></i> Quản lý đánh giá</h1>
</div>

<div class="content-body">
    <!-- Filter -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="" method="GET" class="d-flex gap-3">
                <select name="status" class="form-control" style="width: 200px;">
                    <option value="">Tất cả trạng thái</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                </select>
                <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Lọc</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Người đánh giá</th>
                            <th>Nội dung</th>
                            <th>Sao</th>
                            <th>Ngày</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td>
                                <strong>{{ $review->name }}</strong>
                                @if($review->email)
                                <br><small class="text-muted">{{ $review->email }}</small>
                                @endif
                            </td>
                            <td>{{ Str::limit($review->content, 100) }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $review->rating)
                                    <i class="fas fa-star text-warning"></i>
                                    @else
                                    <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                            </td>
                            <td>{{ $review->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($review->is_approved)
                                <span class="badge bg-success">Đã duyệt</span>
                                @else
                                <span class="badge bg-warning">Chờ duyệt</span>
                                @endif
                                @if($review->is_featured)
                                <span class="badge bg-info">Nổi bật</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.reviews.approve', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $review->is_approved ? 'btn-secondary' : 'btn-success' }}" title="{{ $review->is_approved ? 'Hủy duyệt' : 'Duyệt' }}">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.reviews.feature', $review) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $review->is_featured ? 'btn-info' : 'btn-outline-info' }}" title="{{ $review->is_featured ? 'Bỏ nổi bật' : 'Đánh dấu nổi bật' }}">
                                        <i class="fas fa-star"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">Chưa có đánh giá nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $reviews->links() }}
        </div>
    </div>
</div>
@endsection
