<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends Model
{
    use HasFactory;

    protected $guarded = ['person_id'];

    public function marriage_person(): HasMany
    {
        return $this->hasMany(MarriagePerson::class, 'person_id');
    }

    public function child(): HasOne
    {
        return $this->hasOne(Child::class, 'person_id');
    }

    public function document_person(): HasMany
    {
        return $this->hasMany(DocumentPerson::class, 'person_id');
    }

    public function image_person(): HasMany
    {
        return $this->hasMany(ImagePerson::class, 'person_id');
    }

    public function address_person(): HasMany
    {
        return $this->hasMany(AddressPerson::class, 'person_id');
    }

    public function source_person(): HasMany
    {
        return $this->hasMany(SourcePerson::class, 'person_id');
    }

    public function father_id()
    {
    return $this->hasOne(SELF::class, 'father_id');
    }

    public function mother_id()
    {
    return $this->hasOne(SELF::class, 'mother_id');
    }

    // public function insert() {

    //     $person = new Person;
    
    //     $person->first_name = "Giles";
    //     $person->last_name = "Pugh";
    
    //     $person->save();
    
    //     echo "Insert Successful!";
    
    // }

}
