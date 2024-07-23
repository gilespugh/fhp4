<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Person extends Model
{
    use HasFactory;

    protected $guarded = ['person_id'];

    public function marriage_person(): HasMany
    {
        return $this->hasMany(MarriagePerson::class, 'person_id');
    }

    public function document_person(): HasMany
    {
        return $this->hasMany(DocumentPerson::class, 'person_id');
    }

    public function image_person(): HasMany
    {
        return $this->hasMany(ImagePerson::class, 'person_id');
    }

    public function addresses(): BelongsToMany
    {
        return $this->belongsToMany(Address::class);
    }

    // Each role has a unique features for each person, so a direct one to many relationship
    public function occupation(): HasMany
    {
        return $this->hasMany(Occupation::class, 'person_id');
    }

    public function father_id()
    {
    return $this->hasOne(SELF::class, 'father_id');
    }

    public function mother_id()
    {
    return $this->hasOne(SELF::class, 'mother_id');
    }

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }

}
