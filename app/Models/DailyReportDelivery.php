<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReportDelivery extends Model
{
    protected $fillable = [
        'daily_report_id',
        'user_id',
        'target_phone',
        'status',
        'response_status',
        'response_body',
        'error_message',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    public function report()
    {
        return $this->belongsTo(DailyReport::class, 'daily_report_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
