<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'recruitment_id',
        'full_name',
        'email',
        'phone',
        'birth_date',
        'address',
        'cv_file',
        'cover_letter',
        'experience',
        'status',
        'admin_note',
        'reviewed_at'
    ];

    protected $casts = [
        'birth_date' => 'date',
        'reviewed_at' => 'datetime'
    ];

    // Relationship
    public function recruitment()
    {
        return $this->belongsTo(Recruitment::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    // Accessors
    public function getStatusNameAttribute()
    {
        $statuses = [
            'pending' => 'Chờ xét duyệt',
            'reviewing' => 'Đang xem xét',
            'approved' => 'Đã duyệt',
            'rejected' => 'Từ chối'
        ];
        return $statuses[$this->status] ?? 'Không xác định';
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'warning',
            'reviewing' => 'info',
            'approved' => 'success',
            'rejected' => 'danger'
        ];
        return $badges[$this->status] ?? 'secondary';
    }
}
