<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bannar extends Model {
    use HasFactory;

    protected $table = 'bannars';
    protected $primaryKey = 'Bannar_id';
    public $timestamps = true;

    protected $fillable = [
        'link',
        'describe',
        'img',
        'shoo',
        'instok',
        'is_active'
    ];

    protected $casts = [
        'shoo' => 'boolean',
        'instok' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the image URL
     */
    public function getImageUrlAttribute() {
        if ($this->img) {
            return asset('imgs/Bannars/' . $this->img);
        }
        return asset('imgs/Bannars/avatar1.png');
    }

    /**
     * Scope for active banners
     */
    public function scopeActive($query) {
        return $query->where('shoo', 1);
    }

    /**
     * Scope for available banners
     */
    public function scopeAvailable($query) {
        return $query->where('instok', 1);
    }

    /**
     * Check if banner is active
     */
    public function isActive() {
        return $this->shoo == 1;
    }

    /**
     * Check if banner is available
     */
    public function isAvailable() {
        return $this->instok == 1;
    }
}
