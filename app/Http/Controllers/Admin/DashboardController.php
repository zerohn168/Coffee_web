<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Contact;
use App\Models\Menu;
use App\Models\News;
use App\Models\Category;
use App\Models\Review;
use App\Models\Newsletter;
use App\Models\User;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    /**
     * Trang dashboard admin
     */
    public function index()
    {
        $stats = [
            'menus' => Menu::count(),
            'categories' => Category::count(),
            'banners' => Banner::active()->count(),
            'news' => News::count(),
            'contacts' => Contact::count(),
            'unread_contacts' => Contact::unread()->count(),
            'reviews' => Review::count(),
            'pending_reviews' => Review::pending()->count(),
            'newsletters' => Newsletter::count(),
            'users' => User::count(),
        ];

        // Top viewed menus
        $topMenus = Menu::active()->orderBy('views', 'desc')->limit(5)->get();
        
        // Top viewed news
        $topNews = News::active()->orderBy('views', 'desc')->limit(5)->get();
        
        // Recent activities
        $recentActivities = ActivityLog::with('user')->latest()->limit(10)->get();

        $latestContacts = Contact::latest()->limit(5)->get();
        $latestNews = News::latest()->limit(5)->get();
        $latestReviews = Review::latest()->limit(5)->get();
        $pendingReviews = Review::pending()->latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'stats', 
            'latestContacts', 
            'latestNews', 
            'latestReviews',
            'pendingReviews',
            'topMenus',
            'topNews',
            'recentActivities'
        ));
    }
}
