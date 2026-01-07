@extends('layouts.admin')

@section('title', 'Sửa bài viết')

@section('content')
<div class="page-header">
    <h1><i class="fas fa-edit"></i> Sửa bài viết</h1>
    <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Tiêu đề <span class="required">*</span></label>
                <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $news->title) }}" required>
                @error('title')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="excerpt">Mô tả ngắn</label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="2">{{ old('excerpt', $news->excerpt) }}</textarea>
                <small class="text-muted">Mô tả ngắn hiển thị trong danh sách tin tức</small>
            </div>
            
            <div class="form-group">
                <label for="content">Nội dung <span class="required">*</span></label>
                <textarea id="content" name="content" class="form-control @error('content') is-invalid @enderror" rows="10" required>{{ old('content', $news->content) }}</textarea>
                @error('content')
                <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="image">Ảnh đại diện</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    @if($news->image)
                    <div class="current-image">
                        <small>Ảnh hiện tại:</small>
                        <img src="{{ $news->image_url }}" alt="{{ $news->title }}" width="150">
                    </div>
                    @endif
                </div>
                
                <div class="form-group col-md-6">
                    <label for="published_at">Ngày đăng</label>
                    <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ old('published_at', $news->published_at ? $news->published_at->format('Y-m-d\TH:i') : '') }}">
                </div>
            </div>

            <div class="form-group">
                <label for="tags">Tags</label>
                <select id="tags" name="tags[]" class="form-control" multiple>
                    @foreach($tags as $tag)
                        <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $news->tags->pluck('id')->toArray())) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Giữ Ctrl để chọn nhiều tags</small>
            </div>
            
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $news->is_active) ? 'checked' : '' }}>
                <label for="is_active">Hiển thị trên website</label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Cập nhật bài viết
                </button>
            </div>
        </form>
    </div>
</div>

<!-- CKEditor 5 -->
<script src="https://cdn.ckeditor.com/ckeditor5/40.1.0/classic/ckeditor.js"></script>
<script>
let editor;

ClassicEditor
    .create(document.querySelector('#content'), {
        ckfinder: {
            uploadUrl: '{{ route('admin.news.uploadImage') }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        },
        toolbar: {
            items: [
                'heading', '|',
                'bold', 'italic', 'underline', 'strikethrough', '|',
                'fontSize', 'fontColor', 'fontBackgroundColor', '|',
                'alignment', '|',
                'numberedList', 'bulletedList', '|',
                'indent', 'outdent', '|',
                'link', 'imageUpload', 'blockQuote', 'insertTable', '|',
                'undo', 'redo'
            ],
            shouldNotGroupWhenFull: true
        },
        image: {
            toolbar: [
                'imageTextAlternative', '|',
                'imageStyle:inline',
                'imageStyle:block',
                'imageStyle:side', '|',
                'toggleImageCaption', 'imageResize'
            ]
        },
        table: {
            contentToolbar: [
                'tableColumn',
                'tableRow',
                'mergeTableCells'
            ]
        },
        language: 'vi',
        simpleUpload: {
            uploadUrl: '{{ route('admin.news.uploadImage') }}',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }
    })
    .then(newEditor => {
        editor = newEditor;
        console.log('CKEditor initialized successfully');
    })
    .catch(error => {
        console.error('Error initializing CKEditor:', error);
    });

// Đảm bảo nội dung được submit
document.querySelector('form').addEventListener('submit', function(e) {
    document.querySelector('#content').value = editor.getData();
});
</script>

<style>
.ck-editor__editable {
    min-height: 400px;
}
.ck-content img {
    max-width: 100%;
    height: auto;
}
</style>
@endsection
