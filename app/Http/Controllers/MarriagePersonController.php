<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use App\Models\MarriagePerson;
use Illuminate\Support\Facades\DB;

class MarriagePersonController extends Controller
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
    public function create(Request $request)
    {        
        $person = Person::where('first_name', '=', request()->first_name_1)->where('last_name', '=',  request()->last_name_1)->get();

        $spouse = Person::where('first_name', $request->first_name_2)->where('last_name', $request->last_name_2)->get();

        // dump($person, $spouse);

        return view('/marriage_people/create')->with('person', $person)->with('spouse', $spouse);        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $marriageFields = $request->validate([
            'person_id' => 'nullable',
            'spouse_id' => 'nullable',
            'married' => 'boolean|nullable',
            'civil_partner' => 'boolean|nullable',
            'long_term_relationship' => 'boolean|nullable',
            'marriage_date' => 'before:today|nullable',
            'marriage_location' => 'string|nullable',
            'divorce_date' => 'before:today|nullable',          
            'sources' => 'string|nullable',
        ]);

        MarriagePerson::create($marriageFields);

        return redirect('/home')->with('success', 'Marriage/Partnership stored successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        return view('/marriage_people/search-ids-with-name', ['first_name' => $request->first_name, 'last_name' => $request->last_name]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        // $person = Person::where('first_name', request()->first_name_1)->where('last_name', request()->last_name_1)->first();
        // // dump($person);

        // $person_id = $person->id;
        // // dump($person_id);

        // $spouse = Person::where('first_name', $request->first_name_2)->where('last_name', $request->last_name_2)->first();
        // // dump($spouse);

        // $spouse_id = $spouse->id;
        // // dump($spouse_id);
       
        // $marriage_people = DB::table('marriage_people')
        //     ->where('person_id', $spouse_id)
        //     ->where('spouse_id', $person_id)
        //     ->first();
       
        // if($marriage_people == null){
        //     $marriage_people = DB::table('marriage_people')
        //         ->where('person_id', $person_id)
        //         ->where('spouse_id', $spouse_id)
        //         ->first();
        // }

        // // dump($marriage_people);

        // return view('marriage_people.edit', ['marriage_people' => $marriage_people])->with('person', $person)->with('spouse', $spouse);      
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, MarriagePerson $marriage_people)
    {
        $marriageFields = $request->validate([
            'person_id' => 'nullable',
            'spouse_id' => 'nullable',
            'married' => 'boolean|nullable',
            'civil_partner' => 'boolean|nullable',
            'long_term_relationship' => 'boolean|nullable',
            'marriage_date' => 'before:today|nullable',
            'marriage_location' => 'string|nullable',
            'divorce_date' => 'before:today|nullable',          
            'sources' => 'string|nullable',
        ]);

        $marriage_people->update($marriageFields);

        return redirect('/home')->with('success', 'Marriage/Partnership updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
