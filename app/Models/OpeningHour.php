<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OpeningHour extends Model
{
    use HasFactory;

    protected $fillable = [
        'day_of_week',
        'open_time',
        'close_time',
        'is_closed',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];

    /**
     * Lấy tên ngày trong tuần
     */
    public function getDayNameAttribute()
    {
        $days = [
            0 => 'Chủ nhật',
            1 => 'Thứ 2',
            2 => 'Thứ 3',
            3 => 'Thứ 4',
            4 => 'Thứ 5',
            5 => 'Thứ 6',
            6 => 'Thứ 7',
        ];
        return $days[$this->day_of_week] ?? '';
    }

    /**
     * Format giờ mở cửa
     */
    public function getFormattedHoursAttribute()
    {
        if ($this->is_closed) {
            return 'Đóng cửa';
        }
        return date('H:i', strtotime($this->open_time)) . ' - ' . date('H:i', strtotime($this->close_time));
    }

    /**
     * Lấy giờ mở cửa hôm nay
     */
    public static function getTodayHours()
    {
        $today = date('w'); // 0-6
        return static::where('day_of_week', $today)->first();
    }

    /**
     * Kiểm tra đang mở cửa không
     */
    public static function isOpenNow()
    {
        $today = static::getTodayHours();
        if (!$today || $today->is_closed) {
            return false;
        }
        
        $now = date('H:i:s');
        return $now >= $today->open_time && $now <= $today->close_time;
    }
}
