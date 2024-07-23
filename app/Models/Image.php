<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Image extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function image_person(): HasMany
    {
        return $this->hasMany(ImagePerson::class);
    }

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }
}
