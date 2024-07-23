<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Address extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class);
    }

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }

}
