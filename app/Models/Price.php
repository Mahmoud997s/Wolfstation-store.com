<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Price extends Model {
    use HasFactory;
    protected $primaryKey = 'price_id';
    public $timestamps = true;
    protected $fillable = [
        'currencie_id',
        'post_id',
        'cost',
        'is_active'
    ];
    public function currency() {
        return $this->belongsTo(Currency::class, 'currencie_id', 'currencie_id');
    }
    public function post() {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }
    public function scopeActive($query) {
        return $query->where('is_active', 1);
    }
}
