<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PersonController extends Controller
{
    
    /**
     * Show a list of all of the application's people.
     */
    //Show all people
    public function index() {
        return view('people.index', [
            'people' => Person::all()
        ]);
    }

    // // Search for a couple
    // public function couple(){
    //     return view('marriage_people.create', [
    //         'person' => Person::where('first_name','=', request()->first_name1)->where('last_name', request()->last_name1)->get()
    //     ]);
    // }
    
    //Show selected/single people
    public function show(){
   
        return view('people.show', [
            'people' => Person::where('first_name','=', request()->first_name)->where('last_name', request()->last_name)->get()
        ]);
    }

     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('people.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
            'father_id' =>'nullable',
            'mother_id' =>'nullable',
            'qualifs_medals' => 'string|nullable',
            'country_of_domicile' => 'string|nullable|max:60',
            'principal_occupation' => 'string|nullable|max:255',
            'comment' => 'string|nullable',
            'sources' => 'string|nullable',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);
        

        $person = Person::create($formFields);
        $firstPersonId = $person->id;
        $full_name = $person->first_name . ' ' . $person->last_name;

        return redirect( route('selectNextEntries.show',['firstPersonId' => $firstPersonId, 'full_name' => $full_name ]) )->with('success', 'Person stored successfully');
    }


    /**
     * Show the form for editing a Person.
     */
    public function edit(Person $person)
    {
        return view('people.edit', ['person' => $person]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Person $person)
    {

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

        $person->update($formFields);

        //return redirect('/');

        return back()->with('success', 'Entry edited successfully');
    }

    public function delete(Person $person)
    {
        return view('people.delete', ['person' => $person]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Person $person)
    {
        // // Make sure logged in user is owner
        // if($listing->user_id != auth()->id()) {
        //     abort(403, 'Unauthorized Action');
        // }
        
        // if($listing->logo && Storage::disk('public')->exists($listing->logo)) {
        //     Storage::disk('public')->delete($listing->logo);
        // }

        
        $person->delete();

        return redirect('/')->with('success', 'Person deleted successfully');
    }
}
