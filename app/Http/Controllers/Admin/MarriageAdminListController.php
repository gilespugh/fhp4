<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Person;

use App\Models\Address;
use App\Models\Marriage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MarriageAdminListController extends Controller
{
    public function index()
    { 
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $marriages = Marriage::with('people')->get();   
                
                // dd($marriages);
                    
                return view( 'admin.marriage-admin.marriage-admin-list', ['marriages' => $marriages]);

            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }                
    }
    
     /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.marriage-admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $id = $request->person_id;
        
                $person = Person::find($id); 
                
                $first_name = $person->first_name;        
                $last_name = $person->last_name;

                DB::transaction(function () use($request, $person) {

                    $enteredMarriages = $request-> marriage;  // Get just the  marriage_people (the name of the parent array) information from the $request

                    foreach($enteredMarriages as $marriage){ 

                        $validatedAddress = Validator::make($marriage, [
                            'partner_type' => 'string',                           
                            'marriage_date' => 'date',
                            'marriage_location' => 'string',
                            'divorce_date' => 'date',                            
                            'sources' => 'string',        
                        ]);
                        
                        $user_id['user_id'] = auth()->id();

                        $marriage = $user_id + $marriage; // add at start of array the user_id value for each marriage using array union(+)

                        // dd($marriage);

                        $inputtedAddress = Address::create($marriage);
                        $person-> marriage_people()->attach($inputtedAddress);

                    } // end of foreach loop          

                });

                if ($request->source == "21"){
                    return redirect('home')->with('success', ' Marriage(s) stored successfully');
                }else{
                    return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', ' Marriage(es) stored successfully');
                }          
        
            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }
    }

    /**
     * Show the form for editing a Person.
     */
    public function edit( Marriage $marriage, Person $person, Person $spouse)
    {
        // dd($marriage, $person, $spouse);
        
        return view('admin.marriage-admin.edit', ['marriage' => $marriage, 'person' =>$person, 'spouse' => $spouse]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  Marriage $marriage)
    {
        
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $formFields = $request->validate([            
                    'partner_type' => 'string',                           
                    'marriage_date' => 'date|nullable',
                    'marriage_location' => 'string',
                    'divorce_date' => 'date|nullable',              
                    'sources' => 'string',         
                ]);
        
                $marriage->update($formFields);
        
                return back()->with('success', ' Marriage updated successfully');
                

            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Marriage $marriage)
    {

        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                DB::transaction(function () use ($marriage){
                    $marriage->people()->detach($marriage->spouse_A_id);
                    $marriage->people()->detach($marriage->spouse_B_id);
                    $marriage->delete();
                });

                return redirect('/home')->with('success', 'marriage deleted successfully');
            } else {
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }

    }
}
