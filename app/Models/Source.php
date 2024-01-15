<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Source extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function source_person(): HasMany
    {
        return $this->hasMany(SourcePerson::class);
    }
}
