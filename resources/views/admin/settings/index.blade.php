@extends('layouts.admin')

@section('title', 'Cài đặt Website')

@section('content')
<div class="content-header">
    <h1><i class="fas fa-cog"></i> Cài đặt Website</h1>
</div>

<div class="content-body">
    @if(session('success'))
    <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <!-- Thông tin cơ bản -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Thông tin cơ bản</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="site_name">Tên Website *</label>
                            <input type="text" id="site_name" name="site_name" class="form-control" value="{{ $settings['site_name'] ?? 'Mèo Đen Coffee' }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="site_slogan">Slogan</label>
                            <input type="text" id="site_slogan" name="site_slogan" class="form-control" value="{{ $settings['site_slogan'] ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="site_description">Mô tả SEO</label>
                    <textarea id="site_description" name="site_description" class="form-control" rows="3">{{ $settings['site_description'] ?? '' }}</textarea>
                </div>

                <div class="form-group">
                    <label for="logo">Logo</label>
                    @if(!empty($settings['site_logo']))
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $settings['site_logo']) }}" alt="Logo" style="max-height: 60px;">
                    </div>
                    @endif
                    <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                    <small class="text-muted">Kích thước khuyến nghị: 200x60px</small>
                </div>
            </div>
        </div>

        <!-- Thông tin liên hệ -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-phone"></i> Thông tin liên hệ</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="site_phone">Hotline</label>
                            <input type="text" id="site_phone" name="site_phone" class="form-control" value="{{ $settings['site_phone'] ?? '' }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="site_email">Email</label>
                            <input type="email" id="site_email" name="site_email" class="form-control" value="{{ $settings['site_email'] ?? '' }}">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="site_address">Địa chỉ</label>
                    <input type="text" id="site_address" name="site_address" class="form-control" value="{{ $settings['site_address'] ?? '' }}">
                </div>
            </div>
        </div>

        <!-- Mạng xã hội -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-share-alt"></i> Mạng xã hội</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="site_facebook"><i class="fab fa-facebook"></i> Facebook</label>
                            <input type="url" id="site_facebook" name="site_facebook" class="form-control" value="{{ $settings['site_facebook'] ?? '' }}" placeholder="https://facebook.com/...">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="site_instagram"><i class="fab fa-instagram"></i> Instagram</label>
                            <input type="url" id="site_instagram" name="site_instagram" class="form-control" value="{{ $settings['site_instagram'] ?? '' }}" placeholder="https://instagram.com/...">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Giờ mở cửa -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-clock"></i> Giờ mở cửa</h5>
            </div>
            <div class="card-body">
                @php
                    $dayNames = ['Chủ nhật', 'Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7'];
                @endphp
                @foreach($openingHours as $hour)
                <div class="row mb-2 align-items-center">
                    <div class="col-md-2">
                        <strong>{{ $dayNames[$hour->day_of_week] }}</strong>
                    </div>
                    <div class="col-md-3">
                        <input type="time" name="opening_hours[{{ $hour->day_of_week }}][open_time]" class="form-control" value="{{ $hour->open_time ? date('H:i', strtotime($hour->open_time)) : '07:00' }}">
                    </div>
                    <div class="col-md-1 text-center">đến</div>
                    <div class="col-md-3">
                        <input type="time" name="opening_hours[{{ $hour->day_of_week }}][close_time]" class="form-control" value="{{ $hour->close_time ? date('H:i', strtotime($hour->close_time)) : '22:00' }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-check-label">
                            <input type="checkbox" name="opening_hours[{{ $hour->day_of_week }}][is_closed]" {{ $hour->is_closed ? 'checked' : '' }}>
                            Đóng cửa
                        </label>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Lưu cài đặt
            </button>
        </div>
    </form>
</div>
@endsection
