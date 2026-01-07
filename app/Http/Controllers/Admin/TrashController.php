<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Category;
use App\Models\News;
use App\Models\Banner;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    /**
     * Hiển thị thùng rác
     */
    public function index(Request $request)
    {
        $type = $request->type ?? 'menu';
        
        $items = match($type) {
            'category' => Category::onlyTrashed()->latest()->paginate(15),
            'news' => News::onlyTrashed()->latest()->paginate(15),
            'banner' => Banner::onlyTrashed()->latest()->paginate(15),
            default => Menu::onlyTrashed()->with('category')->latest()->paginate(15),
        };

        return view('admin.trash.index', compact('items', 'type'));
    }

    /**
     * Khôi phục item
     */
    public function restore($type, $id)
    {
        $model = $this->getModel($type);
        $item = $model::onlyTrashed()->findOrFail($id);
        $item->restore();

        return back()->with('success', 'Đã khôi phục thành công.');
    }

    /**
     * Xóa vĩnh viễn
     */
    public function forceDelete($type, $id)
    {
        $model = $this->getModel($type);
        $item = $model::onlyTrashed()->findOrFail($id);
        $item->forceDelete();

        return back()->with('success', 'Đã xóa vĩnh viễn.');
    }

    /**
     * Get model class by type
     */
    private function getModel($type)
    {
        return match($type) {
            'category' => Category::class,
            'news' => News::class,
            'banner' => Banner::class,
            default => Menu::class,
        };
    }
}
