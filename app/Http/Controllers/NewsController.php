<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Setting;

class NewsController extends Controller
{
    /**
     * Danh sách tin tức
     */
    public function index()
    {
        $news = News::active()->published()->latest()->paginate(9);
        $settings = Setting::getAllSettings();

        return view('client.news', compact('news', 'settings'));
    }

    /**
     * Chi tiết tin tức
     */
    public function show($slug)
    {
        $article = News::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $article->incrementViews();

        $relatedNews = News::active()
            ->published()
            ->where('id', '!=', $article->id)
            ->latest()
            ->limit(3)
            ->get();

        $settings = Setting::getAllSettings();

        return view('client.news-detail', compact('article', 'relatedNews', 'settings'));
    }
}
