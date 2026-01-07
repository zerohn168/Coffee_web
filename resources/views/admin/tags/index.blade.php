@extends('layouts.admin')

@section('title', 'Quản lý Tags')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-tags"></i> Quản lý Tags</h1>
    <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Thêm Tag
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
                    <th>Tên Tag</th>
                    <th>Slug</th>
                    <th>Số tin tức</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tags as $tag)
                <tr>
                    <td><strong>{{ $tag->name }}</strong></td>
                    <td><code>{{ $tag->slug }}</code></td>
                    <td>{{ $tag->news_count }}</td>
                    <td>
                        <a href="{{ route('admin.tags.edit', $tag) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.tags.destroy', $tag) }}" method="POST" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-4">Chưa có tag nào.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $tags->links() }}
    </div>
</div>
@endsection
