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
    public function create()
    {
        return view('occupations.create',[
            'people' => Person::where('first_name','=', request()->first_name)->where('last_name', request()->last_name)->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::transaction(function () use($request) {

            $enteredOccupations = $request->occupations;  // Get just the occupations information from the create $request

            // dump($enteredOccupations); // 1

            foreach($enteredOccupations as $occupation){ 
                    
                // dump($occupation); // 2
                
                $validatedOccupation = Validator::make($occupation, [
                    
                    'role' => 'string',
                    'organisation' => 'string|nullable',
                    'comments' => 'string|nullable',
                    'start_date' => 'date|nullable',
                    'end_date' => 'date|nullable',
                        
                ]);

                
                $inputtedOccupation = Occupation::create($occupation);
                            
                // dump($inputtedAddress); // 3

                $lastInsertedID = $inputtedOccupation->id;

                // dd($lastInsertedID);//4

                DB::table('occupation_people')->insert([

                    'occupation_id' => $lastInsertedID,
                    'person_id' => $request->input('person_id'),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            } // end of foreach loop

            $redirectPeople = Person::where('id', $request->person_id)->get();
            
            foreach($redirectPeople as $redirectPerson){
                $first_name = $redirectPerson->first_name;
                $last_name = $redirectPerson->last_name;
            }
            // dd($first_name, $last_name);
            // return redirect( '/form-navigation/select-next-entry')->with('success', 'Occupation(s) stored successfully');
            
            return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', 'Occupation(s) stored successfully');
            
        });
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
