@extends('layouts.admin')

@section('title', 'Danh sách đăng ký Newsletter')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-envelope"></i> Danh sách đăng ký Newsletter</h1>
</div>

<div class="content-body">
    <div class="card">
        <div class="card-body">
            @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
            @endif

            <p class="mb-3"><strong>Tổng số:</strong> {{ $newsletters->total() }} email đăng ký</p>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Ngày đăng ký</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($newsletters as $newsletter)
                        <tr>
                            <td>{{ $newsletter->id }}</td>
                            <td>{{ $newsletter->email }}</td>
                            <td>{{ $newsletter->subscribed_at ? $newsletter->subscribed_at->format('d/m/Y H:i') : $newsletter->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($newsletter->is_active)
                                <span class="badge bg-success">Active</span>
                                @else
                                <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.newsletters.destroy', $newsletter) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa email này?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Chưa có email đăng ký.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $newsletters->links() }}
        </div>
    </div>
</div>
@endsection
