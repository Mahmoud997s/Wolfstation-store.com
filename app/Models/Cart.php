<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $table = 'carts';
    protected $primaryKey = 'cart_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'session_id', // Added for guest cart support
        'post_id',
        'post_con_id',
        'cost',
        'add',
        'options_json',
        'options_hash',
        'options_extra',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'add' => 'integer',
        'options_json' => 'array',
        'options_extra' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    public function postCon()
    {
        return $this->belongsTo(Post_con::class, 'post_con_id', 'id');
    }

    public function getItemAttribute()
    {
        if ($this->post_id) {
            return $this->post;
        } elseif ($this->post_con_id) {
            return $this->postCon;
        }
        return null;
    }
    public function getTotalPriceAttribute()
    {
        // ✅ تعليق عربي: حساب السعر الإجمالي شاملاً سعر المنتج الأساسي + السعر الإضافي للخيارات
        $basePrice = 0;
        if ($this->cost) {
            $basePrice = (float) $this->cost;
        } elseif ($this->post) {
            $basePrice = (float) ($this->post->le ?: ($this->post->cost ?? 0));
        }

        return $basePrice + (float) ($this->options_extra ?? 0);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForCurrentUser($query)
    {
        if (auth()->check()) {
            return $query->where('user_id', auth()->id());
        }
        return $query->where('user_id', 0); // أو يمكنك استخدام الجلسات
    }
}
