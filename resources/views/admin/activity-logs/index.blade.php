@extends('layouts.admin')

@section('title', 'Lịch sử hoạt động')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-history"></i> Lịch sử hoạt động</h1>
</div>

<div class="content-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Thời gian</th>
                            <th>Người thực hiện</th>
                            <th>Hành động</th>
                            <th>Đối tượng</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $log->user->name ?? 'N/A' }}</td>
                            <td>
                                @switch($log->action)
                                    @case('create')
                                        <span class="badge bg-success">Thêm mới</span>
                                        @break
                                    @case('update')
                                        <span class="badge bg-warning">Cập nhật</span>
                                        @break
                                    @case('delete')
                                        <span class="badge bg-danger">Xóa</span>
                                        @break
                                    @case('restore')
                                        <span class="badge bg-info">Khôi phục</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $log->action }}</span>
                                @endswitch
                            </td>
                            <td>{{ $log->model_type }} #{{ $log->model_id }}</td>
                            <td><small>{{ $log->ip_address }}</small></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Chưa có hoạt động nào.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
