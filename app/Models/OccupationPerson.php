<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OccupationPerson extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function occupation(): BelongsTo
    {
        return $this->belongsTo(Occupation::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }  
}
