<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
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
