<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Marriage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function marriage_person(): HasMany
    {
        return $this->hasMany(Marriage_person::class);
    }

    public function child(): HasMany
    {
        return $this->hasMany(Child::class);
    }
}
