@extends('layouts.client')

@section('title', $recruitment->title)

@section('content')
<!-- Hero Section -->
<section class="page-hero" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
    <div class="container">
        <div class="hero-content text-center" style="color: white;">
            <h1>{{ $recruitment->title }}</h1>
            <p><i class="fas fa-map-marker-alt"></i> {{ $recruitment->location }}</p>
        </div>
    </div>
</section>

<!-- Job Details Section -->
<section class="section">
    <div class="container">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="job-detail-card">
                    <!-- Job Info -->
                    <div class="job-info-grid">
                        <div class="info-box">
                            <i class="fas fa-user-tie"></i>
                            <div>
                                <strong>Vị trí</strong>
                                <p>{{ $recruitment->position }}</p>
                            </div>
                        </div>
                        <div class="info-box">
                            <i class="fas fa-briefcase"></i>
                            <div>
                                <strong>Loại công việc</strong>
                                <p>{{ $recruitment->employment_type_name }}</p>
                            </div>
                        </div>
                        @if($recruitment->salary_range)
                        <div class="info-box">
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <strong>Mức lương</strong>
                                <p>{{ $recruitment->salary_range }}</p>
                            </div>
                        </div>
                        @endif
                        <div class="info-box">
                            <i class="fas fa-users"></i>
                            <div>
                                <strong>Số lượng</strong>
                                <p>{{ $recruitment->quantity }} người</p>
                            </div>
                        </div>
                        <div class="info-box">
                            <i class="fas fa-calendar-alt"></i>
                            <div>
                                <strong>Hạn nộp hồ sơ</strong>
                                <p>{{ $recruitment->formatted_deadline }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="job-section">
                        <h3><i class="fas fa-file-alt"></i> Mô tả công việc</h3>
                        <div class="content">{!! nl2br(e($recruitment->description)) !!}</div>
                    </div>

                    <!-- Requirements -->
                    <div class="job-section">
                        <h3><i class="fas fa-clipboard-check"></i> Yêu cầu công việc</h3>
                        <div class="content">{!! nl2br(e($recruitment->requirements)) !!}</div>
                    </div>

                    <!-- Benefits -->
                    @if($recruitment->benefits)
                    <div class="job-section">
                        <h3><i class="fas fa-gift"></i> Quyền lợi</h3>
                        <div class="content">{!! nl2br(e($recruitment->benefits)) !!}</div>
                    </div>
                    @endif

                    <!-- Apply Button -->
                    <div class="apply-section">
                        <button class="btn btn-primary btn-lg" onclick="scrollToForm()">
                            <i class="fas fa-paper-plane"></i> Ứng tuyển ngay
                        </button>
                    </div>
                </div>

                <!-- Application Form -->
                <div class="application-form-wrapper" id="applicationForm">
                    <h3><i class="fas fa-edit"></i> Điền thông tin ứng tuyển</h3>
                    
                    @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                    @endif

                    <form action="{{ route('applications.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="recruitment_id" value="{{ $recruitment->id }}">

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="full_name">Họ và tên *</label>
                                    <input type="text" id="full_name" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
                                    @error('full_name')<span class="error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                    @error('email')<span class="error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Số điện thoại *</label>
                                    <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
                                    @error('phone')<span class="error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="birth_date">Ngày sinh</label>
                                    <input type="date" id="birth_date" name="birth_date" class="form-control" value="{{ old('birth_date') }}">
                                    @error('birth_date')<span class="error">{{ $message }}</span>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Địa chỉ</label>
                            <input type="text" id="address" name="address" class="form-control" value="{{ old('address') }}">
                            @error('address')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="cv_file">
                                <i class="fas fa-file-pdf"></i> Upload CV (PDF, DOC, DOCX - Tối đa 5MB)
                            </label>
                            <input type="file" id="cv_file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx">
                            @error('cv_file')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="experience">Kinh nghiệm làm việc</label>
                            <textarea id="experience" name="experience" class="form-control" rows="4" placeholder="Mô tả kinh nghiệm làm việc của bạn...">{{ old('experience') }}</textarea>
                            @error('experience')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label for="cover_letter">Thư xin việc</label>
                            <textarea id="cover_letter" name="cover_letter" class="form-control" rows="4" placeholder="Tại sao bạn phù hợp với vị trí này...">{{ old('cover_letter') }}</textarea>
                            @error('cover_letter')<span class="error">{{ $message }}</span>@enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Gửi hồ sơ ứng tuyển
                        </button>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar-card">
                    <h4><i class="fas fa-info-circle"></i> Thông tin liên hệ</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-phone"></i> <a href="tel:0123456789">0123 456 789</a></p>
                        <p><i class="fas fa-envelope"></i> <a href="mailto:tuyendung@meodencoffe.vn">tuyendung@meodencoffe.vn</a></p>
                        <p><i class="fas fa-map-marker-alt"></i> {{ $recruitment->location }}</p>
                    </div>
                </div>

                @if($relatedRecruitments->count() > 0)
                <div class="sidebar-card">
                    <h4><i class="fas fa-briefcase"></i> Vị trí khác</h4>
                    <div class="related-jobs">
                        @foreach($relatedRecruitments as $related)
                        <a href="{{ route('recruitments.show', $related->id) }}" class="related-job-item">
                            <strong>{{ $related->title }}</strong>
                            <p>{{ $related->location }}</p>
                            <span class="badge badge-sm badge-primary">{{ $related->employment_type_name }}</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<style>
.job-detail-card {
    background: var(--card-bg);
    border-radius: 15px;
    padding: 30px;
    box-shadow: var(--shadow);
    margin-bottom: 30px;
}

.job-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 2px solid var(--gray-200);
}

.info-box {
    display: flex;
    gap: 15px;
    align-items: start;
}

.info-box i {
    font-size: 1.5rem;
    color: var(--primary-color);
    margin-top: 5px;
}

.info-box strong {
    display: block;
    color: var(--gray-500);
    font-size: 0.9rem;
    margin-bottom: 5px;
}

.info-box p {
    margin: 0;
    font-weight: 600;
    color: var(--text-color);
}

.job-section {
    margin-bottom: 30px;
}

.job-section h3 {
    color: var(--primary-color);
    margin-bottom: 15px;
    padding-bottom: 10px;
    border-bottom: 2px solid var(--accent-color);
}

.job-section .content {
    line-height: 1.8;
    color: var(--text-color);
}

.apply-section {
    text-align: center;
    padding: 30px;
    background: var(--light-color);
    border-radius: 10px;
    margin: 30px 0;
}

.application-form-wrapper {
    background: var(--card-bg);
    border-radius: 15px;
    padding: 30px;
    box-shadow: var(--shadow);
    scroll-margin-top: 100px;
}

.application-form-wrapper h3 {
    color: var(--primary-color);
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--accent-color);
}

.sidebar-card {
    background: var(--card-bg);
    border-radius: 15px;
    padding: 25px;
    box-shadow: var(--shadow);
    margin-bottom: 20px;
}

.sidebar-card h4 {
    color: var(--primary-color);
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--gray-200);
}

.contact-info p {
    margin-bottom: 15px;
}

.contact-info i {
    color: var(--primary-color);
    margin-right: 10px;
    width: 20px;
}

.contact-info a {
    color: var(--text-color);
    text-decoration: none;
}

.contact-info a:hover {
    color: var(--primary-color);
}

.related-job-item {
    display: block;
    padding: 15px;
    background: var(--gray-100);
    border-radius: 10px;
    margin-bottom: 15px;
    text-decoration: none;
    color: var(--text-color);
    transition: var(--transition);
}

.related-job-item:hover {
    background: var(--gray-200);
    transform: translateX(5px);
}

.related-job-item strong {
    display: block;
    margin-bottom: 5px;
    color: var(--primary-color);
}

.related-job-item p {
    margin: 5px 0;
    font-size: 0.9rem;
    color: var(--gray-500);
}

.badge-sm {
    font-size: 0.75rem;
    padding: 3px 8px;
}
</style>

<script>
function scrollToForm() {
    document.getElementById('applicationForm').scrollIntoView({ behavior: 'smooth' });
}
</script>
@endsection
