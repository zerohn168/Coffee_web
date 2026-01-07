<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Setting;

class MenuController extends Controller
{
    /**
     * Hiển thị danh sách menu
     */
    public function index()
    {
        $categories = Category::active()->ordered()->with(['menus' => function ($query) {
            $query->active()->ordered();
        }])->get();
        
        $settings = Setting::getAllSettings();

        return view('client.menu', compact('categories', 'settings'));
    }

    /**
     * Hiển thị menu theo danh mục
     */
    public function category($slug)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $menus = $category->menus()->active()->ordered()->paginate(12);
        $categories = Category::active()->ordered()->get();
        $settings = Setting::getAllSettings();

        return view('client.menu-category', compact('category', 'menus', 'categories', 'settings'));
    }

    /**
     * Chi tiết món
     */
    public function show($slug)
    {
        $menu = Menu::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedMenus = Menu::active()
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->limit(4)
            ->get();
        $settings = Setting::getAllSettings();

        return view('client.menu-detail', compact('menu', 'relatedMenus', 'settings'));
    }

    /**
     * Lấy thông tin món cho modal (AJAX)
     */
    public function getDetail($id)
    {
        $menu = Menu::where('id', $id)->where('is_active', true)->firstOrFail();
        
        // Tăng lượt xem
        $menu->increment('views');
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $menu->id,
                'name' => $menu->name,
                'description' => $menu->description,
                'price' => $menu->price,
                'formatted_price' => $menu->formatted_price,
                'image_url' => $menu->image_url,
                'category' => $menu->category ? $menu->category->name : 'Chưa phân loại',
                'is_featured' => $menu->is_featured,
                'views' => $menu->views
            ]
        ]);
    }
}
