@extends('layouts.client')

@section('title', 'Tin tức')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-newspaper"></i> Tin tức</h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <span>Tin tức</span>
        </nav>
    </div>
</section>

<!-- News Content -->
<section class="news-page">
    <div class="container">
        <div class="news-grid">
            @forelse($news as $article)
            <div class="news-card">
                <div class="news-image">
                    <a href="{{ route('news.show', $article->slug) }}">
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=400'">
                    </a>
                </div>
                <div class="news-content">
                    <div class="news-meta">
                        <span class="news-date"><i class="far fa-calendar-alt"></i> {{ $article->formatted_date }}</span>
                        <span class="news-views"><i class="far fa-eye"></i> {{ $article->views }} lượt xem</span>
                    </div>
                    <h3><a href="{{ route('news.show', $article->slug) }}">{{ $article->title }}</a></h3>
                    <p>{{ Str::limit($article->excerpt, 120) }}</p>
                    <a href="{{ route('news.show', $article->slug) }}" class="read-more">Đọc thêm <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
            @empty
            <div class="empty-state">
                <i class="fas fa-newspaper"></i>
                <p>Chưa có tin tức nào.</p>
            </div>
            @endforelse
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $news->links() }}
        </div>
    </div>
</section>
@endsection
