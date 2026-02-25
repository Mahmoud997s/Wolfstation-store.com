<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Collection extends Model {
    use HasFactory;
    protected $primaryKey = 'collection_id';

    protected $keyType = 'int';
    public $incrementing = true;
    protected $table = 'collections';

    protected $fillable = [
        'home_id',
        'title',
        'describe',
        'kyword',
        'name',
        'text',
        'cost',
        'le',
        'url',
        'img',
        'is_active',
    ];

    public function posts()
    {
        return $this->belongsToMany(Post::class, 'collection_cons', 'collection_id', 'post_id')
            ->where('instok', 1);
    }
}
