<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Recruitment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'position',
        'location',
        'salary_range',
        'employment_type',
        'quantity',
        'description',
        'requirements',
        'benefits',
        'deadline',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'deadline' => 'date',
    ];

    /**
     * Scope: Chỉ lấy tin tuyển dụng đang hoạt động
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Tin tuyển dụng chưa hết hạn
     */
    public function scopeNotExpired($query)
    {
        return $query->where('deadline', '>=', now());
    }

    /**
     * Kiểm tra còn hạn nộp không
     */
    public function getIsExpiredAttribute()
    {
        return $this->deadline < now();
    }

    /**
     * Format deadline
     */
    public function getFormattedDeadlineAttribute()
    {
        return $this->deadline->format('d/m/Y');
    }

    /**
     * Lấy tên loại công việc
     */
    public function getEmploymentTypeNameAttribute()
    {
        $types = [
            'full-time' => 'Toàn thời gian',
            'part-time' => 'Bán thời gian',
            'contract' => 'Hợp đồng',
            'internship' => 'Thực tập',
        ];
        return $types[$this->employment_type] ?? $this->employment_type;
    }
}
