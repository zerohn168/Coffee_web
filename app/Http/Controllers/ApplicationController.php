<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Recruitment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'recruitment_id' => 'required|exists:recruitments,id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // 5MB
            'cover_letter' => 'nullable|string',
            'experience' => 'nullable|string'
        ], [
            'recruitment_id.required' => 'Vị trí tuyển dụng không hợp lệ',
            'full_name.required' => 'Vui lòng nhập họ tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'cv_file.mimes' => 'File CV phải là PDF hoặc DOC/DOCX',
            'cv_file.max' => 'File CV không được vượt quá 5MB'
        ]);

        // Upload CV nếu có
        if ($request->hasFile('cv_file')) {
            $validated['cv_file'] = $request->file('cv_file')->store('cvs', 'public');
        }

        Application::create($validated);

        return redirect()->back()->with('success', 'Đơn ứng tuyển của bạn đã được gửi thành công! Chúng tôi sẽ liên hệ với bạn sớm.');
    }
}
