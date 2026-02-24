<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVital extends Model
{
    use HasFactory;

    protected $table = 'product_vitals';

    protected $fillable = [
        'post_id',
        'parent_id',
        'parent_value',
        'ui_type',
        'label',
        'payload',
        'is_required',
        'is_active'
    ];

    protected $casts = [
        'payload' => 'array',
        'is_required' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }
}
