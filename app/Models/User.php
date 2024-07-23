<?php

namespace App\Models;

use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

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

   // Relationship With Occupation
   public function occupations(): HasMany 
   {
      return $this->hasMany(Occupation::class);
   }

   // Relationship With MarriagePerson
   public function MarriagePerson(): HasMany 
   {
      return $this->hasMany(MarriagePerson::class);
   }
     
   // Relationship With Image
   public function images(): HasMany 
   {
      return $this->hasMany(Image::class);
   }

   // Relationship With Document
   public function documents(): HasMany 
   {
      return $this->hasMany(Document::class);
   }

      // Relationship With Address
      public function addresses(): HasMany 
      {
         return $this->hasMany(Address::class);
      }

   // Relationship With Person
   public function people(): HasMany 
   {
      return $this->hasMany(Person::class);
   }

}
