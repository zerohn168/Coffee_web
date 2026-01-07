<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Menu;
use App\Models\News;
use App\Models\Review;
use App\Models\Setting;
use App\Models\OpeningHour;

class HomeController extends Controller
{
    /**
     * Trang chủ
     */
    public function index()
    {
        $banners = Banner::active()->ordered()->get();
        $categories = Category::active()->ordered()->with('activeMenus')->get();
        $featuredMenus = Menu::active()->featured()->ordered()->limit(6)->get();
        $latestNews = News::active()->published()->latest()->limit(3)->get();
        $reviews = Review::approved()->featured()->latest()->limit(6)->get();
        $settings = Setting::getAllSettings();

        return view('client.home', compact(
            'banners',
            'categories',
            'featuredMenus',
            'latestNews',
            'reviews',
            'settings'
        ));
    }

    /**
     * Trang giới thiệu
     */
    public function about()
    {
        $settings = Setting::getAllSettings();
        return view('client.about', compact('settings'));
    }
}
