<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Tìm kiếm menu
     */
    public function search(Request $request)
    {
        $query = $request->input('q');
        $category = $request->input('category');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $sort = $request->input('sort', 'name');

        $menus = Menu::active()->with('category');

        // Tìm theo tên
        if ($query) {
            $menus->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });
        }

        // Lọc theo danh mục
        if ($category) {
            $menus->where('category_id', $category);
        }

        // Lọc theo giá
        if ($minPrice) {
            $menus->where('price', '>=', $minPrice);
        }
        if ($maxPrice) {
            $menus->where('price', '<=', $maxPrice);
        }

        // Sắp xếp
        switch ($sort) {
            case 'price_asc':
                $menus->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $menus->orderBy('price', 'desc');
                break;
            case 'newest':
                $menus->orderBy('created_at', 'desc');
                break;
            default:
                $menus->orderBy('name', 'asc');
        }

        $menus = $menus->paginate(12)->withQueryString();
        $categories = Category::active()->ordered()->get();
        $settings = Setting::getAllSettings();

        return view('client.search', compact('menus', 'categories', 'settings', 'query', 'category', 'minPrice', 'maxPrice', 'sort'));
    }
}
