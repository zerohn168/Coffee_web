@extends('layouts.admin')

@section('title', 'Quản lý Liên hệ')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-envelope"></i> Quản lý Liên hệ</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th width="50">#</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Chủ đề</th>
                        <th width="150">Ngày gửi</th>
                        <th width="100">Trạng thái</th>
                        <th width="150">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contacts as $contact)
                    <tr class="{{ !$contact->is_read ? 'unread' : '' }}">
                        <td>{{ $contact->id }}</td>
                        <td>
                            <strong>{{ $contact->name }}</strong>
                            @if($contact->phone)
                            <br><small class="text-muted">{{ $contact->phone }}</small>
                            @endif
                        </td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject ?? '-' }}</td>
                        <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            @if($contact->is_read)
                            <span class="badge badge-success">Đã đọc</span>
                            @else
                            <span class="badge badge-warning">Chưa đọc</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-info" title="Xem">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa liên hệ này?')">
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
                        <td colspan="7" class="text-center">Chưa có liên hệ nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{ $contacts->links() }}
    </div>
</div>
@endsection

@push('styles')
<style>
    .unread {
        background: #FFF8E1;
    }
</style>
@endpush
