<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resume extends Model
{
    protected $fillable = ['title', 'path', 'published', 'discoverable'];

    protected function casts(): array
    {
        return ['published' => 'boolean', 'discoverable' => 'boolean'];
    }

    protected $hidden = ['path'];
}
