<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Person;
use App\Models\Occupation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OccupationController extends Controller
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
        return view('occupations.create',[
            'people' => Person::where('first_name','=', $request->first_name)->where('last_name', $request->last_name)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createWithinPerson(Request $request)
    {
        return view('occupations.createWithinPerson',[
            'people' => Person::where('first_name','=', $request->first_name)->where('last_name', $request->last_name)->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $id = $request->person_id;

        $person = Person::find($id); 
        $first_name = $person->first_name;
        $last_name = $person->last_name;


        DB::transaction(function () use($request, $person) {

            $validator = Validator::make($request->all(), [
                'occupations.*.role' => 'required|string',
                'occupations.*.organisation'  => 'string|nullable',
                'occupations.*.comments' => 'string|nullable',
                'occupations.*.start_date' => 'date|before:today|nullable',
                'occupations.*.end_date' => 'date|after:start_date|before:today|nullable',

            ]);

            $enteredOccupations = $request->occupations;  // Get just the occupations information from the create $request           

            foreach($enteredOccupations as $occupation){ 

                $relatedPerson = array('person_id' => $person->id);
                
               
                $occupationAndPerson = $relatedPerson + $occupation; // add at start of array the person_id value for each occupation using array union(+)

                $user_id['user_id'] = auth()->id();

                $occupationAndPerson = $user_id + $occupationAndPerson; // add at start of array the user_id value for each occupation using array union(+)
                
                Occupation::create($occupationAndPerson);
                // $person->occupation()->create($occupationAndPerson); 
                //check if person_id superflous if using this formulation
                            
            } // end of foreach loop

        }); 

        if ($request->source == "21"){ // "21" indicates this is a one-off occupation entry
            return redirect('home')->with('success', 'Occupation(s) stored successfully');
        }else{  // else means this is part of the selectNextEntries process
            return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', 'Occupation(s) stored successfully');  
        }
               
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {        
        $person = Person::where('first_name','=', $request->first_name)->where('last_name', $request->last_name)->first();

        $id = $person->id;
        // dump($id);

        $occupations = Person::find($id)->occupations;
        // dd($occupations);
       
        
        return view('occupations.show', ['occupations' => $occupations, 'person' => $person]);             
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Occupation $occupation, Person $person)
    {
        return view('occupations.edit', ['occupation' => $occupation, 'person' => $person]);    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Occupation $occupation)
    {
        if($occupation->user_id != auth()->id()) {
            // Ensure logged in user is the owner
            abort(403, 'Unauthorised Action');
        }

        $formFields = $request->validate([
            
            'person_id' => 'string|nullable',
            'role' => 'required|string',
            'organisation'  => 'string|nullable',
            'comments' => 'string|nullable',
            'start_date' => 'date|before:today|nullable',
            'end_date' => 'date|after:start_date|before:today|nullable',
        ]);

        $occupation->update($formFields);      

        return back()->with('success', 'Occupation updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Occupation $occupation)
    {
        $occupation->delete();

        return back()->with('success', 'Occupation deleted successfully');
    }
}
