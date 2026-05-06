<?php

namespace App\Modules\Community\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Forum extends Model
{
    protected $fillable = ['name', 'description'];

    public function posts(): HasMany
    {
        return $this->hasMany(ForumPost::class);
    }
}