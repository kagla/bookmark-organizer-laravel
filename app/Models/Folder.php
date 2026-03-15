<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Folder extends Model
{
    protected $fillable = ['name', 'color'];

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
}
