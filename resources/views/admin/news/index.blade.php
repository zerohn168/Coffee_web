@extends('layouts.admin')

@section('title', 'Quản lý Tin tức')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-newspaper"></i> Quản lý Tin tức</h1>
    <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm bài viết
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="80">Ảnh</th>
                        <th>Tiêu đề</th>
                        <th width="100">Lượt xem</th>
                        <th width="120">Ngày đăng</th>
                        <th width="100">Trạng thái</th>
                        <th width="150">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $article)
                    <tr>
                        <td>
                            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="table-img" onerror="this.src='https://via.placeholder.com/60'">
                        </td>
                        <td>
                            <strong>{{ Str::limit($article->title, 50) }}</strong>
                            <br><small class="text-muted">{{ Str::limit($article->excerpt, 80) }}</small>
                        </td>
                        <td>{{ $article->views }}</td>
                        <td>{{ $article->formatted_date }}</td>
                        <td>
                            @if($article->is_active)
                            <span class="badge badge-success">Hiển thị</span>
                            @else
                            <span class="badge badge-secondary">Ẩn</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.news.edit', $article) }}" class="btn btn-sm btn-warning" title="Sửa">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.news.destroy', $article) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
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
                        <td colspan="6" class="text-center">Chưa có bài viết nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $news->links() }}
    </div>
</div>
@endsection
