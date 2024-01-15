<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Marriage extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function marriage_person(): HasMany
    {
        return $this->hasMany(MarriagePerson::class);
    }

    public function child(): HasMany
    {
        return $this->hasMany(Child::class);
    }
}
