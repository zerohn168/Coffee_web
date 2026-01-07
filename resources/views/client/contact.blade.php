@extends('layouts.client')

@section('title', 'Liên hệ')

@section('content')
<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><i class="fas fa-phone"></i> Liên hệ</h1>
        <nav class="breadcrumb">
            <a href="{{ route('home') }}">Trang chủ</a>
            <span>/</span>
            <span>Liên hệ</span>
        </nav>
    </div>
</section>

<!-- Contact Content -->
<section class="contact-page">
    <div class="container">
        <div class="contact-wrapper">
            <!-- Contact Info -->
            <div class="contact-info">
                <h2><span class="cat-icon">🐱</span> Mèo Đen Coffee</h2>
                <p class="slogan">{{ $settings['site_slogan'] ?? '' }}</p>
                
                <div class="info-list">
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Địa chỉ</strong>
                            <p>{{ $settings['site_address'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Điện thoại</strong>
                            <p>{{ $settings['site_phone'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong>
                            <p>{{ $settings['site_email'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div>
                            <strong>Giờ mở cửa</strong>
                            <p>{{ $settings['working_hours'] ?? '' }}</p>
                        </div>
                    </div>
                </div>
                
                <div class="social-links">
                    @if(!empty($settings['site_facebook']))
                    <a href="{{ $settings['site_facebook'] }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    @endif
                    @if(!empty($settings['site_instagram']))
                    <a href="{{ $settings['site_instagram'] }}" target="_blank"><i class="fab fa-instagram"></i></a>
                    @endif
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-wrapper">
                <h2>Gửi tin nhắn cho chúng tôi</h2>
                
                @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                </div>
                @endif
                
                <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                    @csrf
                    
                    <div class="form-group">
                        <label for="name">Họ tên <span class="required">*</span></label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="email">Email <span class="required">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                            <span class="error">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="phone">Số điện thoại</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="subject">Chủ đề</label>
                        <input type="text" id="subject" name="subject" value="{{ old('subject') }}">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Nội dung <span class="required">*</span></label>
                        <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                        @error('message')
                        <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Gửi tin nhắn
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Map -->
        <div class="contact-map">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3919.4946681007846!2d106.69867731471845!3d10.771599992323056!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTDCsDQ2JzE3LjgiTiAxMDbCsDQyJzAzLjIiRQ!5e0!3m2!1svi!2s!4v1577847721134!5m2!1svi!2s" 
                width="100%" 
                height="400" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>
@endsection
