<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Lấy danh sách menu thuộc danh mục này
     */
    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    /**
     * Lấy danh sách menu đang hoạt động
     */
    public function activeMenus()
    {
        return $this->hasMany(Menu::class)->where('is_active', true);
    }

    /**
     * Scope: Chỉ lấy danh mục đang hoạt động
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Sắp xếp theo thứ tự
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc');
    }
}
