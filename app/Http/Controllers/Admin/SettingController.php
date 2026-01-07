<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\OpeningHour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Trang cài đặt
     */
    public function index()
    {
        $settings = Setting::getAllSettings();
        $openingHours = OpeningHour::orderBy('day_of_week')->get();
        
        // Nếu chưa có opening hours, tạo mặc định
        if ($openingHours->isEmpty()) {
            for ($i = 0; $i <= 6; $i++) {
                OpeningHour::create([
                    'day_of_week' => $i,
                    'open_time' => '07:00:00',
                    'close_time' => '22:00:00',
                    'is_closed' => false,
                ]);
            }
            $openingHours = OpeningHour::orderBy('day_of_week')->get();
        }

        return view('admin.settings.index', compact('settings', 'openingHours'));
    }

    /**
     * Cập nhật cài đặt
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_slogan' => 'nullable|string|max:500',
            'site_description' => 'nullable|string',
            'site_email' => 'nullable|email',
            'site_phone' => 'nullable|string|max:20',
            'site_address' => 'nullable|string|max:500',
            'site_facebook' => 'nullable|url',
            'site_instagram' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,svg|max:2048',
        ]);

        // Update settings
        foreach ($validated as $key => $value) {
            if ($key !== 'logo') {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }
        }

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');
            $path = $logo->store('settings', 'public');
            Setting::updateOrCreate(
                ['key' => 'site_logo'],
                ['value' => $path]
            );
        }

        // Update opening hours
        if ($request->has('opening_hours')) {
            foreach ($request->opening_hours as $day => $data) {
                OpeningHour::updateOrCreate(
                    ['day_of_week' => $day],
                    [
                        'open_time' => $data['open_time'] ?? '07:00',
                        'close_time' => $data['close_time'] ?? '22:00',
                        'is_closed' => isset($data['is_closed']),
                    ]
                );
            }
        }

        // Clear settings cache để hiển thị thay đổi ngay lập tức
        Setting::clearCache();

        return back()->with('success', 'Cập nhật cài đặt thành công.');
    }
}
