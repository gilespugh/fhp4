<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Model
{
    use HasFactory, Notifiable;

    /**
     * These attributes are mass-asignable
     * 
     * @var array
     */

     protected $fillable = [
        'name',
        'email',
        'password',
     ];

     /**
     * These attributes should be hidden for arrays
     * 
     * @var array
     */

     protected $hidden = [
        'password',
        'remember_token',
     ];

     


}
