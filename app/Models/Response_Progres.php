<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Response_Progres extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'response_id',
        'histories',
    ];
}
