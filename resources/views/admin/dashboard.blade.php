@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1>Dashboard</h1>
    <p>Chào mừng bạn đến với trang quản trị Mèo Đen Coffee</p>
</div>

<!-- Stats Cards Row 1 -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: #E3F2FD; color: #1976D2;">
            <i class="fas fa-coffee"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['menus'] }}</h3>
            <p>Món trong menu</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #E8F5E9; color: #388E3C;">
            <i class="fas fa-list"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['categories'] }}</h3>
            <p>Danh mục</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #FFF3E0; color: #F57C00;">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['news'] }}</h3>
            <p>Bài viết</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #FCE4EC; color: #C2185B;">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['contacts'] }}</h3>
            <p>Liên hệ ({{ $stats['unread_contacts'] }} chưa đọc)</p>
        </div>
    </div>
</div>

<!-- Stats Cards Row 2 -->
<div class="stats-grid" style="margin-top: 1.5rem;">
    <div class="stat-card">
        <div class="stat-icon" style="background: #FFF8E1; color: #FFA000;">
            <i class="fas fa-star"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['reviews'] ?? 0 }}</h3>
            <p>Đánh giá ({{ $stats['pending_reviews'] ?? 0 }} chờ duyệt)</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #E1F5FE; color: #0288D1;">
            <i class="fas fa-mail-bulk"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['newsletters'] ?? 0 }}</h3>
            <p>Đăng ký nhận tin</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #F3E5F5; color: #7B1FA2;">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['users'] ?? 0 }}</h3>
            <p>Tài khoản admin</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon" style="background: #ECEFF1; color: #546E7A;">
            <i class="fas fa-images"></i>
        </div>
        <div class="stat-info">
            <h3>{{ $stats['banners'] }}</h3>
            <p>Banner</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <!-- Latest Reviews -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-star"></i> Đánh giá chờ duyệt</h2>
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm">Xem tất cả</a>
        </div>
        <div class="card-body">
            @if(isset($pendingReviews) && $pendingReviews->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tên</th>
                            <th>Đánh giá</th>
                            <th>Ngày gửi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingReviews as $review)
                        <tr>
                            <td>{{ $review->name }}</td>
                            <td>
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="color: {{ $i <= $review->rating ? '#FFC107' : '#DDD' }}; font-size: 12px;"></i>
                                @endfor
                            </td>
                            <td>{{ $review->created_at->format('d/m/Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted">Không có đánh giá nào chờ duyệt.</p>
            @endif
        </div>
    </div>

    <!-- Latest Contacts -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-envelope"></i> Liên hệ mới nhất</h2>
            <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm">Xem tất cả</a>
        </div>
        <div class="card-body">
            @if($latestContacts->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Họ tên</th>
                            <th>Email</th>
                            <th>Ngày gửi</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestContacts as $contact)
                        <tr>
                            <td>{{ $contact->name }}</td>
                            <td>{{ $contact->email }}</td>
                            <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                @if($contact->is_read)
                                <span class="badge badge-success">Đã đọc</span>
                                @else
                                <span class="badge badge-warning">Chưa đọc</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted">Chưa có liên hệ nào.</p>
            @endif
        </div>
    </div>
    
    <!-- Latest News -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-newspaper"></i> Tin tức mới nhất</h2>
            <a href="{{ route('admin.news.index') }}" class="btn btn-sm">Xem tất cả</a>
        </div>
        <div class="card-body">
            @if($latestNews->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Tiêu đề</th>
                            <th>Lượt xem</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestNews as $news)
                        <tr>
                            <td>{{ Str::limit($news->title, 40) }}</td>
                            <td>{{ $news->views }}</td>
                            <td>
                                @if($news->is_active)
                                <span class="badge badge-success">Hiển thị</span>
                                @else
                                <span class="badge badge-secondary">Ẩn</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted">Chưa có tin tức nào.</p>
            @endif
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-history"></i> Hoạt động gần đây</h2>
            <a href="{{ route('admin.activity-logs.index') }}" class="btn btn-sm">Xem tất cả</a>
        </div>
        <div class="card-body">
            @if(isset($recentActivities) && $recentActivities->count() > 0)
            <div class="activity-list">
                @foreach($recentActivities as $activity)
                <div class="activity-item">
                    <div class="activity-icon">
                        @switch($activity->action)
                            @case('create')
                                <i class="fas fa-plus-circle" style="color: #4CAF50;"></i>
                                @break
                            @case('update')
                                <i class="fas fa-edit" style="color: #2196F3;"></i>
                                @break
                            @case('delete')
                                <i class="fas fa-trash" style="color: #F44336;"></i>
                                @break
                            @default
                                <i class="fas fa-info-circle" style="color: #9E9E9E;"></i>
                        @endswitch
                    </div>
                    <div class="activity-content">
                        <strong>{{ $activity->user->name ?? 'System' }}</strong>
                        {{ $activity->description }}
                        <small class="text-muted">{{ $activity->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-muted">Chưa có hoạt động nào được ghi nhận.</p>
            @endif
        </div>
    </div>
</div>

<!-- Top Items Section -->
<div class="dashboard-grid" style="margin-top: 1.5rem;">
    <!-- Top Menu Items -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-fire"></i> Menu được xem nhiều nhất</h2>
        </div>
        <div class="card-body">
            @if(isset($topMenus) && $topMenus->count() > 0)
            <div class="top-items-list">
                @foreach($topMenus as $index => $menu)
                <div class="top-item">
                    <span class="rank">#{{ $index + 1 }}</span>
                    <div class="item-info">
                        <strong>{{ $menu->name }}</strong>
                        <small>{{ number_format($menu->price) }}đ</small>
                    </div>
                    <span class="views">{{ $menu->views }} lượt xem</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-muted">Chưa có dữ liệu.</p>
            @endif
        </div>
    </div>

    <!-- Top News -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-eye"></i> Tin tức xem nhiều nhất</h2>
        </div>
        <div class="card-body">
            @if(isset($topNews) && $topNews->count() > 0)
            <div class="top-items-list">
                @foreach($topNews as $index => $newsItem)
                <div class="top-item">
                    <span class="rank">#{{ $index + 1 }}</span>
                    <div class="item-info">
                        <strong>{{ Str::limit($newsItem->title, 30) }}</strong>
                        <small>{{ $newsItem->created_at->format('d/m/Y') }}</small>
                    </div>
                    <span class="views">{{ $newsItem->views }} lượt xem</span>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-muted">Chưa có dữ liệu.</p>
            @endif
        </div>
    </div>
</div>
@endsection

<style>
.activity-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}
.activity-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
}
.activity-icon {
    font-size: 1.2rem;
}
.activity-content {
    flex: 1;
}
.activity-content small {
    display: block;
    margin-top: 0.25rem;
}
.top-items-list {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}
.top-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.5rem;
    background: #f8f9fa;
    border-radius: 8px;
}
.top-item .rank {
    font-weight: bold;
    color: #6c757d;
    width: 30px;
}
.top-item .item-info {
    flex: 1;
}
.top-item .item-info strong {
    display: block;
}
.top-item .item-info small {
    color: #6c757d;
}
.top-item .views {
    font-size: 0.875rem;
    color: #888;
}
</style>
