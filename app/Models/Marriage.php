<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Marriage extends Model
{
    use HasFactory;
    protected $guarded = ['person_id'];

    // protected $fillable = ['partner_type','marriage_date', 'marriage_location','divorce_date', 'sources'];

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'marriage_person', 'marriage_id', 'person_id');
    }

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }
}


