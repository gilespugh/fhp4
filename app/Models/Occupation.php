<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Occupation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function occupation_person(): HasMany
    {
        return $this->hasMany(OccupationPerson::class);
    }
}
