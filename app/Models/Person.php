<?php

namespace App\Models;

use App\Models\Child;
use App\Models\Image_person;
use App\Models\Source_person;
use App\Models\Address_person;
use App\Models\Document_person;
use App\Models\Person_marriage;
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
        return $this->hasMany(Marriage_person::class);
    }

    public function child(): HasOne
    {
        return $this->hasOne(Child::class);
    }

    public function document_person(): HasMany
    {
        return $this->hasMany(Document_person::class);
    }

    public function image_person(): HasMany
    {
        return $this->hasMany(Image_person::class);
    }

    public function address_person(): HasMany
    {
        return $this->hasMany(Address_person::class);
    }

    public function source_person(): HasMany
    {
        return $this->hasMany(Source_person::class);
    }

}
