<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostOptionInput extends Model {
    protected $table = 'post_options_input';
    protected $fillable = [
        'post_option_id',
        'name',
    ];

    protected $casts = [
        'id' => 'integer',
        'post_option_id' => 'integer',
    ];

    public function postOption() {
        return $this->belongsTo(PostOption::class, 'post_option_id');
    }
}
