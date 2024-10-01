<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Person;
use Illuminate\Http\Request;


class PersonController extends Controller
{
    
    /**
     * Show a list of all of the application's people.
     */
    //Show all people
    public function index() {
        return view('people.index', [
            'people' => Person::orderBy('last_name', 'desc')->get()
        ]);
    }
    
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
                'date_of_birth' => 'required|date|before:today',
                'place_of_birth' => 'string|nullable',
                'date_of_death' => 'date|after:date_of_birth|before:today|nullable',
                'place_of_death'  => 'string|nullable',
                'adopted' => 'boolean',
                'father_first_name' => 'string|nullable|max:40',
                'father_last_name' => 'string|nullable',
                'mother_first_name' => 'string|nullable|max:40',
                'mother_last_name' => 'string|nullable',
                'father_id' =>'string|nullable',
                'mother_id' =>'string|nullable',
                'qualifs_medals' => 'string|nullable',
                'country_of_domicile' => 'string|nullable|max:60',
                'principal_occupation' => 'string|nullable|max:255',
                'comment' => 'string|nullable',
                'sources' => 'string|nullable',
                'created_at' => 'date',
                'updated_at' => 'date',
            ]);

            $formFields['user_id'] = auth()->id();

            $person = Person::create($formFields);
            $first_name = $person->first_name;
            $last_name = $person->last_name;

            

        return to_route('selectNextEntries.show', ['person' => $person, 'first_name' => $first_name, 'last_name' => $last_name  ])->with('success', 'Person stored successfully');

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

        if($person->user_id != auth()->id()) {
            // Ensure logged in user is the owner
            abort(403, 'Unauthorised Action');
        }

        $formFields = $request->validate([
            
            'title' => 'string|nullable',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_names' => 'string|nullable',
            'previous_or_maiden_name' => 'string|nullable',
            'previous_name2' => 'string|nullable',
            'nickname' => 'string|nullable',
            'gender' => 'string|nullable',
            'date_of_birth' => 'required|date|before:today',
            'place_of_birth' => 'string|nullable',
            'date_of_death' => 'date|after:date_of_birth|before:today|nullable',
            'place_of_death'  => 'string|nullable',
            'adopted' => 'boolean',
            'father_first_name' => 'string|nullable|max:40',
            'father_last_name' => 'string|nullable',
            'mother_first_name' => 'string|nullable|max:40',
            'mother_last_name' => 'string|nullable',
            'father_id' =>'string|nullable',
            'mother_id' =>'string|nullable',
            'qualifs_medals' => 'string|nullable',
            'country_of_domicile' => 'string|nullable|max:60',
            'principal_occupation' => 'string|nullable|max:255',
            'comment' => 'string|nullable',
            'sources' => 'string|nullable',
            'created_at' => 'date',
            'updated_at' => 'date',
        ]);

        $person->update($formFields);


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
        // Make sure logged in user is owner
        if($person->user_id != auth()->id()) {
            abort(403, 'Unauthorized Action');
        }
       
        $person->delete();

        return redirect('/')->with('success', 'Person deleted successfully');
    }

    public function parent_update()
    {
        $people = Person::get();

        foreach($people as $person){
            
            if(isset($person->father_first_name) && isset($person->father_last_name)){
                $dt1_f = new Carbon($person->date_of_birth);                
                $dt2_f = new Carbon($person->date_of_birth);
                
                $seventy_f = date($dt1_f->subYears(70));
                $fifteen_f = date($dt2_f->subYears(15));
                
                // add try ... catch
                $fathers = Person::where('first_name', '=', $person->father_first_name)->where('last_name', '=', $person->father_last_name)->whereBetween('date_of_birth',  [$seventy_f, $fifteen_f ])->get();
                
                foreach($fathers as $father){
                    // dump($father->id);

                    $person->father_id = $father->id;
                        $person->save();
                    
                    // EXISTS
                    // if(!Person::where('id', $person->id)->where('father_id', $person->father_id)->exists()){
                    //     $person->father_id = $father->id;
                    //     $person->save(); 
                    // }                    
                }            
            }
            if(isset($person->mother_first_name) && isset($person->mother_last_name)){
                
                $dt1_m = new Carbon($person->date_of_birth);                
                $dt2_m = new Carbon($person->date_of_birth);
                
                $seventy_m = date($dt1_m->subYears(70));
                $fifteen_m = date($dt2_m->subYears(15));
                
                // add try ... catch
                $mothers = Person::where('first_name', '=', $person->mother_first_name)->where('last_name', '=', $person->mother_last_name)->whereBetween('date_of_birth',  [$seventy_m, $fifteen_m ])->get();
                
                foreach($mothers as $mother){
                    // dump($mother->id);
                    $person->mother_id = $mother->id;
                        $person->save(); 

                    // EXISTS
                    // if(!Person::where('id', $person->id)->where('mother_id', $person->mother_id)->exists()){
                    //     $person->mother_id = $mother->id;
                    //     $person->save(); 
                    // }
                } 
            }                
        }
    }
}
