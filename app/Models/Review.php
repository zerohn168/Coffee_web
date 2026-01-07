<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'menu_id',
        'name',
        'email',
        'content',
        'rating',
        'images',
        'is_featured',
        'is_approved',
        'admin_reply',
        'admin_replied_at',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_approved' => 'boolean',
        'rating' => 'integer',
        'images' => 'array',
        'admin_replied_at' => 'datetime',
    ];

    /**
     * Scope: Đánh giá đã duyệt
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope: Đánh giá nổi bật
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Chờ duyệt
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    /**
     * Hiển thị số sao dạng icon
     */
    public function getStarsHtmlAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $this->rating 
                ? '<i class="fas fa-star text-warning"></i>' 
                : '<i class="far fa-star text-warning"></i>';
        }
        return $stars;
    }

    /**
     * Món ăn được đánh giá
     */
    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    /**
     * Lấy danh sách ảnh
     */
    public function getImageUrlsAttribute()
    {
        if (!$this->images) {
            return [];
        }
        return array_map(function($image) {
            return asset('storage/' . $image);
        }, $this->images);
    }

    /**
     * Kiểm tra đã có phản hồi chưa
     */
    public function getHasReplyAttribute()
    {
        return !empty($this->admin_reply);
    }
}
