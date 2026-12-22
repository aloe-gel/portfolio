<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'slug', 'excerpt', 'body', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
