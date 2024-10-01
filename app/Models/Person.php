<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Person extends Model
{
    use HasFactory;

    protected $guarded = ['person_id'];

    public function addresses(): BelongsToMany
    {
        return $this->belongsToMany(Address::class);
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class);
    }

    public function images(): BelongsToMany
    {
        return $this->belongsToMany(Image::class);
    }


    public function marriages(): BelongsToMany
    {
        return $this->belongsToMany(Marriage::class, 'marriage_person', 'person_id', 'marriage_id');
    }


    // Each role has a unique features for each person, so a direct one to many relationship
    public function occupations(): HasMany
    {
        return $this->hasMany(Occupation::class);
    }

    /**
     * PARENT - CHILD RELATIONSHIPS 
     **/

    /**
     * This will give model's father 
     * @return BelongsTo
     */
    public function father(): BelongsTo
    {
        return $this->belongsTo(self::class, 'father_id');
    }

    /**
     * This will give model's father, father's father, and so on until root.  
     * @return BelongsTo
     */
    public function fatherRecursive(): BelongsTo
    {
        return $this->father()->with('fatherRecursive');
    }

    /**
     * Get current model's all recursive fathers in a collection in a flat structure.
     */
    public function fatherRecursiveFlatten()
    {
        $result = collect();
        $item = $this->fatherRecursive;
        if ($item instanceof Person) {
            $result->push($item);
            $result = $result->merge($item->fatherRecursiveFlatten());
        }
        return $result;
    }

    /**
     * This will give model's Children via the father
     * @return HasMany
     */
    public function childrenOfFather(): HasMany
    {
        return $this->hasMany(self::class, 'father_id');
    }

    /**
     * This will give model's Children, Children's Children in the father's line and so on until last node. 
     * @return HasMany
     */
    public function childrenOfFatherRecursive(): HasMany
    {
        return $this->childrenOfFather()->with('childrenOfFatherRecursive');
    }


    /**
     * This will give model's mother 
     * @return BelongsTo
     */
    public function mother(): BelongsTo
    {
        return $this->belongsTo(self::class, 'mother_id');
    }

    /**
     * This will give model's mother, mother's mother, and so on until root.  
     * @return BelongsTo
     */
    public function motherRecursive(): BelongsTo
    {
        return $this->mother()->with('motherRecursive');
    }

    /**
     * Get current model's all recursive mothers in a collection in a flat structure.
     */
    public function motherRecursiveFlatten()
    {
        $result = collect();
        $item = $this->motherRecursive;
        if ($item instanceof Person) {
            $result->push($item);
            $result = $result->merge($item->motherRecursiveFlatten());
        }
        return $result;
    }

    /**
     * This will give model's mother's children
     * @return HasMany
     */
    public function childrenOfMother(): HasMany
    {
        return $this->hasMany(self::class, 'mother_id');
    }

    /**
     * This will give model's mother's Children, Children's Children and so on until last node. 
     * @return HasMany
     */
    public function childrenOfMotherRecursive(): HasMany
    {
        return $this->childrenOfMother()->with('childrenOfMotherRecursive');
    }
    


    

    // Relationship To User
    public function users() {
        return $this->belongsTo(User::class);
    }

}
