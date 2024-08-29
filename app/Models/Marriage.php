<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Marriage extends Model
{
    use HasFactory;

    protected $casts = [
        'marriage_date' => 'datetime',
        'divorce_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'marriage_person', 'marriage_id', 'person_id');
    }

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }
}


