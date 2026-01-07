<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NewsTag extends Model
{
    protected $fillable = [
        'news_id',
        'tag_id',
    ];

    /**
     * Tin tức
     */
    public function news()
    {
        return $this->belongsTo(News::class);
    }

    /**
     * Tag
     */
    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }
}
