<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SourcePerson extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function source(): BelongsTo
    {
        return $this->belongsTo(Source::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }  
}
