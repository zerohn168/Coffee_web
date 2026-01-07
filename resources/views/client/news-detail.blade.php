@extends('layouts.client')

@section('title', $article->title)

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>{{ $article->title }}</h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('news') }}">Tin tức</a>
            <span>/</span>
            <span>{{ Str::limit($article->title, 30) }}</span>
        </nav>
    </div>
</section>

<!-- Article Content -->
<section class="article-page">
    <div class="container">
        <div class="article-wrapper">
            <article class="article-content">
                <div class="article-meta">
                    <span><i class="far fa-calendar-alt"></i> {{ $article->formatted_date }}</span>
                    <span><i class="far fa-eye"></i> {{ $article->views }} lượt xem</span>
                </div>
                
                @if($article->image)
                <div class="article-image">
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}">
                </div>
                @endif
                
                <div class="article-body">
                    {!! $article->content !!}
                </div>
                
                <div class="article-share">
                    <span>Chia sẻ:</span>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" target="_blank" class="share-btn facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}" target="_blank" class="share-btn twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                </div>
            </article>
            
            <!-- Related News -->
            @if($relatedNews->count() > 0)
            <aside class="related-news">
                <h3>Tin tức liên quan</h3>
                @foreach($relatedNews as $related)
                <div class="related-item">
                    <div class="related-image">
                        <a href="{{ route('news.show', $related->slug) }}">
                            <img src="{{ $related->image_url }}" alt="{{ $related->title }}" onerror="this.src='https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=200'">
                        </a>
                    </div>
                    <div class="related-content">
                        <h4><a href="{{ route('news.show', $related->slug) }}">{{ Str::limit($related->title, 50) }}</a></h4>
                        <span class="date">{{ $related->formatted_date }}</span>
                    </div>
                </div>
                @endforeach
            </aside>
            @endif
        </div>
    </div>
</section>
@endsection
