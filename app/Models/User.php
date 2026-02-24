<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $fillable = [
        'name',
        'email',
        'phone',
        'pass',
        'onlin',
        'shoo',
        'img'
    ];

    public function getAuthPassword() {
        return $this->pass;
    }
    public function likes() {
        return $this->hasMany(Like::class, 'user_id', 'user_id');
    }
    public function carts() {
        return $this->hasMany(Cart::class, 'user_id', 'user_id');
    }
    public function getFavoritesCountAttribute() {
        return $this->likes()->count();
    }
    public function getCartCountAttribute() {
        return $this->carts()->count();
    }
}
