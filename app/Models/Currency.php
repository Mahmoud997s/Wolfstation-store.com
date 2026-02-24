<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model {
    use HasFactory;

    protected $primaryKey = 'currencie_id';
    public $timestamps = true;

    protected $fillable = [
        'name',
        'cost',
        'logo',
        'is_active'
    ];
    public function prices() {
        return $this->hasMany(Price::class, 'currencie_id', 'currencie_id');
    }
    public function scopeActive($query) {
        return $query->where('is_active', 1);
    }
}
