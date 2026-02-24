<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class imgpost extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'post_id', // معرف البوست
        'img',     // اسم الصورة
    ];
}
