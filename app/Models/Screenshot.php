<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Screenshot extends Model
{
    protected $fillable = ['project_id', 'alt', 'position', 'path'];

    protected $hidden = ['path'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
