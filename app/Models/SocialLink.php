<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['label', 'url', 'position', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
