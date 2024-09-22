<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Marriage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MarriageController extends Controller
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
        $spouses_A = Person::where('first_name', '=', request()->first_name_1)->where('last_name', '=',  request()->last_name_1)->get();

        $spouses_B = Person::where('first_name', $request->first_name_2)->where('last_name', $request->last_name_2)->get();
        
        foreach($spouses_A as $first_spouse){
            $spouse_A = $first_spouse;
        }

        foreach($spouses_B as $second_spouse){
            $spouse_B = $second_spouse;
        }

        return view('/marriage/create')->with('spouse_A', $spouse_A)->with('spouse_B', $spouse_B);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $marriageFields = $request->validate([
            'spouse_A_id' => 'string',
            'spouse_B_id' => 'string',
            'partner_type' => 'nullable',
            'marriage_date' => 'date|before:today|nullable',
            'marriage_location' => 'string|nullable',
            'divorce_date' => 'date|after:marriage_date|before:today|nullable',
            'sources' => 'string|nullable',
        ]);

        $user_id['user_id'] = auth()->id();

        $marriageFields = $user_id + $marriageFields; // add at start of array the user_id value for each address using array union(+)

        $marriage = Marriage::create($marriageFields);
        
        DB::transaction(function () use ($marriage){
            $marriage->people()->attach($marriage->spouse_A_id);
            $marriage->people()->attach($marriage->spouse_B_id);
        });


        return redirect('/home')->with('success', 'Marriage/Partnership stored successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        return view('/marriage/search-ids-with-name', ['first_name' => $request->first_name, 'last_name' => $request->last_name]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $spouses_A = Person::where('first_name', '=', request()->first_name_1)->where('last_name', '=',  request()->last_name_1)->get();

        $spouses_B = Person::where('first_name', $request->first_name_2)->where('last_name', $request->last_name_2)->get();
        
        foreach($spouses_A as $first_spouse){
            $spouse_A = $first_spouse;
        }

        foreach($spouses_B as $second_spouse){
            $spouse_B = $second_spouse;
        }

        $marriage = DB::table('marriages')
            ->where('spouse_A_id', $spouse_A->id)
            ->where('spouse_B_id', $spouse_B->id)
            ->first();
       
        if($marriage == null){ //order fungible so if null, reverse the sequence
            $marriage = DB::table('marriages')
                ->where('spouse_A_id', $spouse_A->id)
                ->where('spouse_B_id', $spouse_B->id)
                ->first();
        }

        return view('marriage/edit')->with('marriage', $marriage)->with('spouse_A', $spouse_A)->with('spouse_B', $spouse_B);
             
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Marriage $marriage)
    {
        if($marriage->user_id != auth()->id()) {
            // Ensure logged in user is the owner
            abort(403, 'Unauthorised Action');
        }

        // NB Spouse ID fields not updatable as would change the marriage partners
        $marriageFields = $request->validate([            
            
            'partner_type' => 'nullable',
            'marriage_date' => 'before:today|nullable',
            'marriage_location' => 'string|nullable',
            'divorce_date' => 'before:today|nullable',          
            'sources' => 'string|nullable',
        ]);
    
        $marriage->update($marriageFields);

        return redirect('/home')->with('success', 'Marriage/Partnership updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Can only be deleted by Administrator not User
    }
}
