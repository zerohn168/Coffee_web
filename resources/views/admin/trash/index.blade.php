@extends('layouts.admin')

@section('title', 'Thùng rác')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-trash-restore"></i> Thùng rác</h1>
</div>

<div class="content-body">
    <!-- Tabs -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="btn-group">
                <a href="{{ route('admin.trash.index', ['type' => 'menu']) }}" class="btn {{ $type == 'menu' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="fas fa-coffee"></i> Menu
                </a>
                <a href="{{ route('admin.trash.index', ['type' => 'category']) }}" class="btn {{ $type == 'category' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="fas fa-list"></i> Danh mục
                </a>
                <a href="{{ route('admin.trash.index', ['type' => 'news']) }}" class="btn {{ $type == 'news' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="fas fa-newspaper"></i> Tin tức
                </a>
                <a href="{{ route('admin.trash.index', ['type' => 'banner']) }}" class="btn {{ $type == 'banner' ? 'btn-primary' : 'btn-outline-primary' }}">
                    <i class="fas fa-image"></i> Banner
                </a>
            </div>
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
                            <th>ID</th>
                            <th>Tên</th>
                            <th>Ngày xóa</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name ?? $item->title }}</td>
                            <td>{{ $item->deleted_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.trash.restore', ['type' => $type, 'id' => $item->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" title="Khôi phục">
                                        <i class="fas fa-trash-restore"></i> Khôi phục
                                    </button>
                                </form>
                                <form action="{{ route('admin.trash.forceDelete', ['type' => $type, 'id' => $item->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa vĩnh viễn? Không thể khôi phục!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Xóa vĩnh viễn">
                                        <i class="fas fa-times"></i> Xóa vĩnh viễn
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">Thùng rác trống.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection
