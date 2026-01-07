@extends('layouts.admin')

@section('title', 'Quản lý Media')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-images"></i> Quản lý Media</h1>
</div>

<div class="content-body">
    <!-- Upload Form -->
    <div class="card mb-4">
        <div class="card-body">
            <h5><i class="fas fa-upload"></i> Upload ảnh mới</h5>
            <form action="{{ route('admin.media.upload') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-3 align-items-end">
                @csrf
                <div class="flex-grow-1">
                    <input type="file" name="file" class="form-control" accept="image/*" required>
                    <small class="text-muted">Chấp nhận: JPG, PNG, GIF, WebP. Tối đa 5MB.</small>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-upload"></i> Upload
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <!-- Media Grid -->
    <div class="card">
        <div class="card-body">
            <div class="media-grid">
                @forelse($media as $item)
                <div class="media-item">
                    <div class="media-preview">
                        @if($item->is_image)
                        <img src="{{ $item->url }}" alt="{{ $item->filename }}">
                        @else
                        <i class="fas fa-file fa-3x"></i>
                        @endif
                    </div>
                    <div class="media-info">
                        <p class="media-name" title="{{ $item->filename }}">{{ Str::limit($item->filename, 20) }}</p>
                        <p class="media-size">{{ $item->formatted_size }}</p>
                    </div>
                    <div class="media-actions">
                        <button type="button" class="btn btn-sm btn-info" onclick="copyToClipboard('{{ $item->url }}')" title="Copy URL">
                            <i class="fas fa-copy"></i>
                        </button>
                        <form action="{{ route('admin.media.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Xóa file này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="empty-media">
                    <i class="fas fa-images"></i>
                    <p>Chưa có media nào.</p>
                </div>
                @endforelse
            </div>

            {{ $media->links() }}
        </div>
    </div>
</div>

<style>
.media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
    gap: 20px;
}
.media-item {
    border: 1px solid #eee;
    border-radius: 10px;
    overflow: hidden;
    background: #fff;
}
.media-preview {
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
}
.media-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: cover;
}
.media-info {
    padding: 10px;
    border-top: 1px solid #eee;
}
.media-name {
    font-size: 0.85rem;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.media-size {
    font-size: 0.75rem;
    color: #999;
    margin: 5px 0 0;
}
.media-actions {
    padding: 10px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 5px;
}
.empty-media {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px;
    color: #999;
}
.empty-media i {
    font-size: 4rem;
    margin-bottom: 15px;
}
</style>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Đã copy URL!');
    });
}
</script>
@endsection
