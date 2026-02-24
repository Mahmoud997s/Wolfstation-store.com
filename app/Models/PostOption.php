<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PostOption extends Model {
    protected $table = 'post_options';
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'post_id',
        'type',
        'depends_on_option_id',
        'depends_on_value',
        'name',
        'is_active',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'id' => 'integer',
        'post_id' => 'integer',
        'depends_on_option_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    public function post() {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    public function options() {
        return $this->hasMany(PostOptionOption::class, 'post_option_id');
    }

    public function inputs() {
        return $this->hasMany(PostOptionInput::class, 'post_option_id');
    }

    public function selects() {
        return $this->hasMany(PostOptionSelect::class, 'post_option_id');
    }

    public function details() {
        switch ($this->type) {
            case 'options':
                return $this->hasMany(PostOptionOption::class, 'post_option_id');
            case 'input':
                return $this->hasMany(PostOptionInput::class, 'post_option_id');
            case 'select':
                return $this->hasMany(PostOptionSelect::class, 'post_option_id');
            default:
                return null;
        }
    }
}
