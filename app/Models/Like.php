<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model {
    protected $table = 'likes';
    protected $primaryKey = 'like_id';
    public $timestamps = true;

    protected $fillable = [
        'user_id',
        'session_id',
        'post_id',
        'post_con_id'
    ];
    public function user() {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function post() {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }
    public function post_con() {
        return $this->belongsTo(Post_con::class, 'post_con_id', 'post_con_id');
    }
}
