<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credential extends Model
{
    protected $fillable = ['kind', 'title', 'organization', 'starts_on', 'ends_on', 'description', 'url', 'published'];

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }
}
