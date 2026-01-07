<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
    ];

    /**
     * Tự động tạo slug từ name
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tag) {
            if (empty($tag->slug)) {
                $tag->slug = Str::slug($tag->name);
            }
        });

        static::updating(function ($tag) {
            if ($tag->isDirty('name')) {
                $tag->slug = Str::slug($tag->name);
            }
        });
    }

    /**
     * Tin tức có tag này
     */
    public function news()
    {
        return $this->belongsToMany(News::class, 'news_tags');
    }

    /**
     * Đếm số tin tức
     */
    public function getNewsCountAttribute()
    {
        return $this->news()->count();
    }
}
