<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MarriagePerson extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $table = 'marriage_person';
    
}
