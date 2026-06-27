<?php

namespace App\Models;

use App\Models\User;
use App\Models\Branch;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    protected $fillable = [
        'branch_id',
        'user_id',
        'report_date',
        'omzet',
        'total_transaksi',
        'produk_terlaris',
        'stok_menipis',
        'kondisi_customer',
        'kendala',
        'catatan',
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function deliveries()
    {
        return $this->hasMany(DailyReportDelivery::class);
    }
}
