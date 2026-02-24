<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostOptionOption extends Model {
    protected $table = 'post_options_option';
    protected $fillable = [
        'post_option_id',
        'name',
        'price',
    ];

    protected $casts = [
        'post_option_id' => 'integer',
        'price' => 'decimal:2',
    ];

    public function postOption() {
        return $this->belongsTo(PostOption::class, 'post_option_id');
    }
}
