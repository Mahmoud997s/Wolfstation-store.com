<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostOptionSelect extends Model {
    protected $table = 'post_options_select';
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
