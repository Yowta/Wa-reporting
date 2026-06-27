<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'nama_cabang',
        'alamat',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function reports()
    {
        return $this->hasMany(DailyReport::class);
    }
}
