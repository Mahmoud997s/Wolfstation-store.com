<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offar extends Model
{
    use HasFactory;

    protected $table = 'offars';
    protected $primaryKey = 'offar_id';
    public $timestamps = true;

    protected $fillable = [
        'cat_id',
        'bab_id',
        'brand_id',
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
        'updated' // legacy
    ];

    protected $casts = [
        'shoo' => 'boolean',
        'instok' => 'boolean',
        'is_active' => 'boolean',
        'updated_at' => 'datetime'
    ];
}
