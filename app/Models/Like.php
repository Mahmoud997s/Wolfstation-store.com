<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model {
    protected $table = 'likes';
    protected $primaryKey = 'like_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'post_con_id'
    ];
    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function post() {
        return $this->belongsTo(Post::class, 'post_con_id', 'post_id');
    }
}
