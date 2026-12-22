<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['id', 'name', 'headline', 'intro', 'bio', 'availability', 'available'];

    protected function casts(): array
    {
        return ['available' => 'boolean'];
    }
}
