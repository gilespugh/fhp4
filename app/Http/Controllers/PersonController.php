<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PersonController extends Controller
{
        
    
        // // Store Listing Data
        // public function store(Request $request) {
        //     $formFields = $request->validate([
        //         'title' => 'required',
        //         'company' => ['required', Rule::unique('listings', 'company')],
        //         'location' => 'required',
        //         'website' => 'required',
        //         'email' => ['required', 'email'],
        //         'tags' => 'required',
        //         'description' => 'required'
        //     ]);
    
        //     if($request->hasFile('logo')) {
        //         $formFields['logo'] = $request->file('logo')->store('logos', 'public');
        //     }
    
        //     $formFields['user_id'] = auth()->id();
    
        //     Listing::create($formFields);
    
        //     return redirect('/')->with('message', 'Listing created successfully!');
        // }
    
        // // Show Edit Form
        // public function edit(Listing $listing) {
        //     return view('listings.edit', ['listing' => $listing]);
        // }
    
        // // Update Listing Data
        // public function update(Request $request, Listing $listing) {
        //     // Make sure logged in user is owner
        //     if($listing->user_id != auth()->id()) {
        //         abort(403, 'Unauthorized Action');
        //     }
            
        //     $formFields = $request->validate([
        //         'title' => 'required',
        //         'company' => ['required'],
        //         'location' => 'required',
        //         'website' => 'required',
        //         'email' => ['required', 'email'],
        //         'tags' => 'required',
        //         'description' => 'required'
        //     ]);
    
        //     if($request->hasFile('logo')) {
        //         $formFields['logo'] = $request->file('logo')->store('logos', 'public');
        //     }
    
        //     $listing->update($formFields);
    
        //     return back()->with('message', 'Listing updated successfully!');
        // }
    
        // // Delete Listing
        // public function destroy(Listing $listing) {
        //     // Make sure logged in user is owner
        //     if($listing->user_id != auth()->id()) {
        //         abort(403, 'Unauthorized Action');
        //     }
            
        //     if($listing->logo && Storage::disk('public')->exists($listing->logo)) {
        //         Storage::disk('public')->delete($listing->logo);
        //     }
        //     $listing->delete();
        //     return redirect('/')->with('message', 'Listing deleted successfully');
        // }
    
        // // Manage Listings
        // public function manage() {
        //     return view('listings.manage', ['listings' => auth()->user()->listings()->get()]);
        // }

    /**
     * Show a list of all of the application's people.
     */
    //Show all people
    public function index() {
        return view('people.index', [
            'people' => Person::all()
        ]);
    }
    
    //Show selected/single people
    public function show(){
   
        return view('people.show', [
            'people' => Person::where('first_name','=', request()->first_name )->where('last_name', request()->last_name)->get()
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

        Person::create($formFields);

        return redirect('/');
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
        //dump($person->id,$person->first_name,$person->last_name, $person->previous_or_maiden_name );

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

        return back()->with('message', 'Listing updated successfully');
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
