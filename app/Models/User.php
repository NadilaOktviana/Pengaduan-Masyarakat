<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Report;
use App\Models\Staff_Province;
use App\Models\Comment;


class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'email',
        'password',
        'role',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function Staff_Provinces()
    {
        return $this->hasOne(Staff_Province::class, 'user_id', 'id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
