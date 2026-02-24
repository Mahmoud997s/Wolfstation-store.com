<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bab extends Model {
    protected $table = 'babs';
    protected $primaryKey = 'bab_id';
    public $timestamps = false;
    protected $fillable = [
        'cat_id',
        'title',
        'describe',
        'kyword',
        'name',
        'text',
        'cost',
        'le',
        'url',
        'img',
        'is_active',
        'created_at',
        'updated_at'
    ];
    protected $casts = [
        'is_active' => 'boolean'
    ];
    public function category() {
        return $this->belongsTo(Cat::class, 'cat_id', 'cat_id');
    }
}
