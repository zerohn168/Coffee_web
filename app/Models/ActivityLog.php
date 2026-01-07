<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'action',
        'model_type',
        'model_id',
        'old_values',
        'new_values',
        'ip_address',
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    /**
     * Relationship: User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Lấy model đã thay đổi
     */
    public function getModelAttribute()
    {
        $class = 'App\\Models\\' . $this->model_type;
        if (class_exists($class)) {
            return $class::withTrashed()->find($this->model_id);
        }
        return null;
    }

    /**
     * Format action tiếng Việt
     */
    public function getActionTextAttribute()
    {
        return match($this->action) {
            'create' => 'Thêm mới',
            'update' => 'Cập nhật',
            'delete' => 'Xóa',
            'restore' => 'Khôi phục',
            default => $this->action,
        };
    }

    /**
     * Log activity
     */
    public static function log($action, $model, $oldValues = null, $newValues = null)
    {
        return static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => class_basename($model),
            'model_id' => $model->id,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
        ]);
    }
}
