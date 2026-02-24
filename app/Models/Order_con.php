<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order_con extends Model
{
    protected $table = 'order_cons';
    protected $primaryKey = 'order_con_id';

    protected $fillable = [
        'order_id',
        'post_id',
        'cost',
        'le',
        'anser',
        'title_post',
        'img_post',
        'options_json',
        'options_hash',
        'options_extra',
        'add',
        'name',
        'payment',
        'phone',
        'email',
        'text_msg',
        'user_id',
        'delivery_file'
    ];

    protected $casts = [
        'options_json' => 'array',
        'options_extra' => 'float',
    ];
    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }
}
