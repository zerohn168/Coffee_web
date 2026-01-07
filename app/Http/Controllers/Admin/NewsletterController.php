<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Newsletter;

class NewsletterController extends Controller
{
    /**
     * Danh sách subscribers
     */
    public function index()
    {
        $newsletters = Newsletter::latest()->paginate(20);
        return view('admin.newsletters.index', compact('newsletters'));
    }

    /**
     * Xóa subscriber
     */
    public function destroy(Newsletter $newsletter)
    {
        $newsletter->delete();
        return back()->with('success', 'Đã xóa email khỏi danh sách.');
    }
}
