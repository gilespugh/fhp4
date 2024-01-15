<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends Model
{
    use HasFactory;

    protected $guarded = ['person_id'];

    public function marriage_person(): HasMany
    {
        return $this->hasMany(MarriagePerson::class);
    }

    public function child(): HasOne
    {
        return $this->hasOne(Child::class);
    }

    public function document_person(): HasMany
    {
        return $this->hasMany(DocumentPerson::class);
    }

    public function image_person(): HasMany
    {
        return $this->hasMany(ImagePerson::class);
    }

    public function address_person(): HasMany
    {
        return $this->hasMany(AddressPerson::class);
    }

    public function source_person(): HasMany
    {
        return $this->hasMany(SourcePerson::class);
    }
}
