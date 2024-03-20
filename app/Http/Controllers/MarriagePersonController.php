<?php

namespace App\Http\Controllers;

use App\Models\MarriagePerson;
use App\Models\Person;
use Illuminate\Http\Request;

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
