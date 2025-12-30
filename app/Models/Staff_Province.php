<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff_Province extends Model
{
    use HasFactory;

    protected $table = "staff_provinces";
    protected $fillable = [
        'user_id',
        'province',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

