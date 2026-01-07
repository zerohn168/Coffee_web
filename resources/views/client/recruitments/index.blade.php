@extends('layouts.client')

@section('title', 'Tuyển dụng')

@section('content')
<!-- Hero Section -->
<section class="page-hero">
    <div class="container">
        <div class="hero-content text-center">
            <h1><i class="fas fa-briefcase"></i> Tuyển dụng</h1>
            <p>Gia nhập đội ngũ Mèo Đen Coffee - Nơi đam mê được thăng hoa</p>
        </div>
    </div>
</section>

<!-- Recruitments Section -->
<section class="section">
    <div class="container">
        @if($recruitments->count() > 0)
        <div class="recruitments-grid">
            @foreach($recruitments as $recruitment)
            <div class="recruitment-card">
                <div class="recruitment-header">
                    <h3>{{ $recruitment->title }}</h3>
                    <span class="badge badge-primary">{{ $recruitment->employment_type_name }}</span>
                </div>
                <div class="recruitment-body">
                    <div class="recruitment-info">
                        <div class="info-item">
                            <i class="fas fa-user-tie"></i>
                            <span><strong>Vị trí:</strong> {{ $recruitment->position }}</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Địa điểm:</strong> {{ $recruitment->location }}</span>
                        </div>
                        @if($recruitment->salary_range)
                        <div class="info-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <span><strong>Mức lương:</strong> {{ $recruitment->salary_range }}</span>
                        </div>
                        @endif
                        <div class="info-item">
                            <i class="fas fa-users"></i>
                            <span><strong>Số lượng:</strong> {{ $recruitment->quantity }} người</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span><strong>Hạn nộp:</strong> {{ $recruitment->formatted_deadline }}</span>
                        </div>
                    </div>
                    <div class="recruitment-description">
                        {{ Str::limit(strip_tags($recruitment->description), 150) }}
                    </div>
                </div>
                <div class="recruitment-footer">
                    <a href="{{ route('recruitments.show', $recruitment->id) }}" class="btn btn-primary">
                        <i class="fas fa-info-circle"></i> Chi tiết & Ứng tuyển
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $recruitments->links() }}
        </div>
        @else
        <div class="empty-state">
            <i class="fas fa-inbox"></i>
            <h3>Hiện tại chưa có vị trí tuyển dụng nào</h3>
            <p>Vui lòng quay lại sau hoặc liên hệ trực tiếp với chúng tôi</p>
        </div>
        @endif
    </div>
</section>

<style>
.page-hero {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: white;
    padding: 80px 0;
    margin-bottom: 50px;
}

.hero-content h1 {
    font-size: 3rem;
    margin-bottom: 15px;
}

.hero-content p {
    font-size: 1.2rem;
    opacity: 0.9;
}

.recruitments-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.recruitment-card {
    background: var(--card-bg);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
    display: flex;
    flex-direction: column;
}

.recruitment-card:hover {
    box-shadow: var(--shadow-hover);
    transform: translateY(-5px);
}

.recruitment-header {
    background: var(--primary-color);
    color: white;
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.recruitment-header h3 {
    margin: 0;
    font-size: 1.3rem;
    flex: 1;
}

.recruitment-body {
    padding: 20px;
    flex: 1;
}

.recruitment-info {
    margin-bottom: 15px;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 0.95rem;
}

.info-item i {
    color: var(--primary-color);
    width: 20px;
    text-align: center;
}

.recruitment-description {
    color: var(--gray-500);
    line-height: 1.6;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid var(--gray-200);
}

.recruitment-footer {
    padding: 20px;
    background: var(--gray-100);
    text-align: center;
}

.empty-state {
    text-align: center;
    padding: 80px 20px;
}

.empty-state i {
    font-size: 5rem;
    color: var(--gray-200);
    margin-bottom: 20px;
}

.empty-state h3 {
    color: var(--gray-500);
    margin-bottom: 10px;
}

.empty-state p {
    color: var(--gray-500);
}

@media (max-width: 768px) {
    .recruitments-grid {
        grid-template-columns: 1fr;
    }
    
    .page-hero {
        padding: 50px 0;
    }
    
    .hero-content h1 {
        font-size: 2rem;
    }
}
</style>
@endsection
