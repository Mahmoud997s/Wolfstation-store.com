<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'post_id';
    public $timestamps = true;

    protected $fillable = [
        'cat_id',
        'bab_id',
        'brand_id',
        'title',
        'describe',
        'kyword',
        'name',
        'text',
        'cost',
        'le',
        'old_price',
        'url',
        'img',
        'imgdes',
        'iframe',
        'iframe2',
        'ask',
        'is_active',
        'is_best_seller',
        'sales_count'
    ];

    protected $casts = [
        'is_like' => 'boolean',
        'is_active' => 'boolean',
        'is_best_seller' => 'boolean',
        'le' => 'float',
        'old_price' => 'float'
    ];

    public function prices()
    {
        return $this->hasMany(Price::class, 'post_id', 'post_id');
    }

    public function postOptions()
    {
        return $this->hasMany(PostOption::class, 'post_id', 'post_id')
            ->where('is_active', 1);
    }

    public function category()
    {
        return $this->belongsTo(Cat::class, 'cat_id', 'cat_id');
    }

    public function bab()
    {
        return $this->belongsTo(Bab::class, 'bab_id', 'bab_id');
    }

    public function likes()
    {
        return $this->hasMany(Like::class, 'post_id', 'post_id');
    }

    public function carts()
    {
        return $this->hasMany(Cart::class, 'post_id', 'post_id');
    }

    public function imgposts()
    {
        return $this->hasMany(Imgpost::class, 'post_id', 'post_id');
    }

    public function inCart()
    {
        if (auth()->check()) {
            return $this->hasOne(Cart::class, 'post_id', 'post_id')
                ->where('user_id', auth()->id());
        }
        return null;
    }

    public function getInCartAttribute()
    {
        if (auth()->check()) {
            return $this->inCart()->exists();
        }
        return false;
    }

    public function userLike()
    {
        $user_id = auth()->id() ?? session('user_id');
        $session_id = \Illuminate\Support\Facades\Session::getId();
        
        return $this->hasOne(Like::class, 'post_id', 'post_id')
            ->where(function($query) use ($user_id, $session_id) {
                if ($user_id) $query->where('user_id', $user_id);
                if ($session_id) $query->orWhere('session_id', $session_id);
            });
    }

    public function getIsLikeAttribute()
    {
        if (auth()->check()) {
            return $this->userLike()->exists();
        }
        return false;
    }

    public function getConvertedPriceAttribute()
    {
        if (session('currencie_cost')) {
            return number_format($this->le / session('currencie_cost'), 2, '.', '');
        }
        return $this->le;
    }

    public function getConvertedOldPriceAttribute()
    {
        if (!$this->old_price) {
            return null;
        }
        if (session('currencie_cost')) {
            return number_format($this->old_price / session('currencie_cost'), 2, '.', '');
        }
        return $this->old_price;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeWithImage($query)
    {
        return $query->whereNotNull('img')->where('img', '!=', '');
    }
}
