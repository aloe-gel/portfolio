<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['id', 'site_name', 'description', 'blog_enabled', 'indexable'];

    protected function casts(): array
    {
        return ['blog_enabled' => 'boolean', 'indexable' => 'boolean'];
    }
}
