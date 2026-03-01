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

    // AUTH NOTE: Password column stores bcrypt (new) or SHA1 (legacy) hashes.
    // Login flows auto-upgrade SHA1 → bcrypt on successful authentication.
    // Admin auth (separate Admin model) still uses SHA1 — planned for future migration.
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
