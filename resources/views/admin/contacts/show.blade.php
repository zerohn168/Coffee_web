@extends('layouts.admin')

@section('title', 'Chi tiết Liên hệ')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-envelope-open"></i> Chi tiết Liên hệ</h1>
    <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="contact-detail">
            <div class="detail-row">
                <label>Họ tên:</label>
                <span>{{ $contact->name }}</span>
            </div>
            
            <div class="detail-row">
                <label>Email:</label>
                <span><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></span>
            </div>
            
            @if($contact->phone)
            <div class="detail-row">
                <label>Điện thoại:</label>
                <span><a href="tel:{{ $contact->phone }}">{{ $contact->phone }}</a></span>
            </div>
            @endif
            
            @if($contact->subject)
            <div class="detail-row">
                <label>Chủ đề:</label>
                <span>{{ $contact->subject }}</span>
            </div>
            @endif
            
            <div class="detail-row">
                <label>Ngày gửi:</label>
                <span>{{ $contact->created_at->format('d/m/Y H:i:s') }}</span>
            </div>
            
            <div class="detail-row">
                <label>Trạng thái:</label>
                <span>
                    @if($contact->is_read)
                    <span class="badge badge-success">Đã đọc</span>
                    @else
                    <span class="badge badge-warning">Chưa đọc</span>
                    @endif
                </span>
            </div>
            
            <div class="detail-message">
                <label>Nội dung:</label>
                <div class="message-content">
                    {{ $contact->message }}
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="mailto:{{ $contact->email }}?subject=Re: {{ $contact->subject ?? 'Phản hồi từ Mèo Đen Coffee' }}" class="btn btn-primary">
                <i class="fas fa-reply"></i> Trả lời qua Email
            </a>
            <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" style="display:inline" onsubmit="return confirm('Bạn có chắc muốn xóa liên hệ này?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Xóa liên hệ
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .contact-detail {
        max-width: 800px;
    }
    
    .detail-row {
        display: flex;
        padding: 12px 0;
        border-bottom: 1px solid #eee;
    }
    
    .detail-row label {
        font-weight: 600;
        width: 150px;
        color: #666;
    }
    
    .detail-message {
        margin-top: 20px;
    }
    
    .detail-message label {
        display: block;
        font-weight: 600;
        color: #666;
        margin-bottom: 10px;
    }
    
    .message-content {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        white-space: pre-wrap;
        line-height: 1.6;
    }
</style>
@endpush
