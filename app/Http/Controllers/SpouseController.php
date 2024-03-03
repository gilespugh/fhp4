<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Marriage;
use Illuminate\Http\Request;
use App\Models\MarriagePerson;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;


class SpouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(String $firstPersonId, String $full_name)
    {
        dump($firstPersonId, $full_name);

        return view('spouses.create-spouse')->with(['firstPersonId' => $firstPersonId, 'full_name' => $full_name]);
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, String $firstPersonId, String $full_name)
    {
        try{
            DB::transaction(function () use ($request, $firstPersonId, $full_name){  
                
                dump($firstPersonId, $full_name);
        
                $formFields = $request->validate([
                    'title' => 'string|nullable',
                    'first_name' => 'required|string|max:255',
                    'last_name' => 'required|string|max:255',
                    'middle_names' => 'string|nullable',
                    'previous_or_maiden_name' => 'string|nullable',
                    'previous_name2' => 'string|nullable',
                    'nickname' => 'string|nullable',
                    'gender' => 'string|nullable',
                    'date_of_birth' => 'required|before:today',
                    'place_of_birth' => 'string|nullable',
                    'date_of_death' => 'before:today|nullable',
                    'place_of_death'  => 'string|nullable',
                    'adopted' => 'boolean',
                    'father_first_name' => 'string|nullable|max:40',
                    'father_last_name' => 'string|nullable',
                    'mother_first_name' => 'string|nullable|max:40',
                    'mother_last_name' => 'string|nullable',
                    'father_id' =>['nullable', Rule::unique('people', 'father_id')],
                    'mother_id' =>['nullable', Rule::unique('people', 'mother_id')],
                    'qualifs_medals' => 'string|nullable',
                    'country_of_domicile' => 'string|nullable|max:60',
                    'principal_occupation' => 'string|nullable|max:255',
                    'comment' => 'string|nullable',
                    'sources' => 'string|nullable',
                    'created_at' => 'date',
                    'updated_at' => 'date',
                ]);

                $marriageFields = $request->validate([
                    'married' => 'boolean',
                    'civil_partner' => 'boolean',
                    'long_term_relationship' => 'boolean',
                    'marriage_date' => 'before:today|nullable',
                    'marriage_location' => 'string|nullable',
                    'divorce_date' => 'before:today|nullable',
                    'created_at' => 'date',
                    'updated_at' => 'date',
                ]);

                $spouse = Person::create($formFields);

                $marriage = Marriage::create($marriageFields);

                // Following fields have all been validated at the Spouse entry stage
                MarriagePerson::create([
                    'person_id' => $spouse->id,
                    'marriage_id' => $marriage->id,
                ]);

                MarriagePerson::create([
                    'person_id' => $firstPersonId,
                    'marriage_id' => $marriage->id,
                ]);

                return redirect( route('selectNextEntries.show',['firstPersonId' => $firstPersonId, 'full_name' => $full_name]) )->with('success', 'Spouse/partner and marriage stored successfully');
            });

        }catch (\Exception $e) {
            Log::debug($e->getMessage());
            throw ValidationException::withMessages([
                'error' => 'Something bad happened. Please try again.'
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
