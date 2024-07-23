<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function document_person(): HasMany
    {
        return $this->hasMany(DocumentPerson::class);
    }

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }
}
