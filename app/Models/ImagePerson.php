<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ImagePerson extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function image(): BelongsTo
    {
        return $this->belongsTo(Image::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

}
