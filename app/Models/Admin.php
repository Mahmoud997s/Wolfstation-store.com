<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    use HasFactory;

    protected $table = 'admins';
    protected $primaryKey = 'admin_id';

    protected $fillable = [
        'setting_id',
        'name',
        'email',
        'phone',
        'img',
        'pass',
        'vlcod',
        'onlin',
        'shoo'
    ];

    public function settings()
    {
        return $this->belongsTo(Setting::class, 'setting_id', 'setting_id');
    }
}
