<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Occupation extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // protected $casts = [
    //     'start_date' => 'date:Y/m/d',
    //     'end_date' => 'date:Y/m/d',
    // ];

    public function people(): BelongsTo
    {
        return $this->belongsTo(Person::class, "id");
    }
    
    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }   
}
