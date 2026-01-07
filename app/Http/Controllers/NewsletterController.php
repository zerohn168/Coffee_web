<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    /**
     * Đăng ký nhận tin
     */
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Email không hợp lệ.',
            'email.unique' => 'Email này đã được đăng ký nhận tin.',
        ]);

        Newsletter::create([
            'email' => $validated['email'],
        ]);

        return back()->with('newsletter_success', 'Đăng ký nhận tin thành công! Cảm ơn bạn đã quan tâm.');
    }
}
