<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model {
    use HasFactory;

    protected $table = 'bannars';
    protected $primaryKey = 'Bannar_id';
    public $timestamps = true;

    protected $fillable = [
        'link',
        'describe',
        'img',
        'is_active'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];
    public function getImageUrlAttribute() {
        if ($this->img) {
            return asset('imgs/Bannars/' . $this->img);
        }
        return asset('imgs/Bannars/avatar1.png');
    }
}
