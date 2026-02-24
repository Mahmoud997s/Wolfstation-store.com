<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cat extends Model {
    use HasFactory;

    protected $table = 'cats';
    protected $primaryKey = 'cat_id';
    public $timestamps = true;

    protected $fillable = [
        'home_id',
        'title',
        'describe',
        'kyword',
        'name',
        'text',
        'url',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
