<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blogseo extends Model
{
    use HasFactory;

    protected $table = 'blogseos';
    protected $primaryKey = 'blogseo_id';
    public $timestamps = true;

    protected $fillable = [
        'tayeb',
        'link',
        'title',
        'describe',
        'kyword',
        'name',
        'text',
        'url',
        'img',
        'shoo',
        'instok',
        'is_active',
        'updated'
    ];

    protected $casts = [
        'shoo' => 'boolean',
        'instok' => 'boolean',
        'is_active' => 'boolean',
        'updated_at' => 'datetime'
    ];
}
