<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AddressPerson extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }
   
}
