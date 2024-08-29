<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Image;
use App\Models\Person;
use App\Models\Address;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class AddressAdminListController extends Controller
{
    /**
     * Show a list of all of the application's addresses.
     */
    public function index()
    { 
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $addressesWithPeople = Address::with('people')->get();              
                    
                return view( 'admin.address-admin.address-admin-list', ['addressesWithPeople' => $addressesWithPeople]);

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
        return view('admin.person-admin.create');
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

                    $enteredAddresses = $request->addresses;  // Get just the addresses (the name of the parent array) information from the $request

                    foreach($enteredAddresses as $address){ 

                        $validatedAddress = Validator::make($address, [
                            'start_date' => 'date|nullable',
                            'end_date' => 'date|nullable',
                            'building_name' => 'string|nullable',
                            'number_road_name' => 'string',
                            'village_area_of_town' => 'string|nullable',
                            'town_city' => 'string',
                            'county_state' => 'string|nullable',
                            'postal_code' => 'string',
                            'country' => 'string|nullable',
                            'landline_telephone' => 'string|nullable',
                            'mobile_telephone' => 'string|nullable',
                            'email'  => 'email:rfc,dns|nullable',
                            'other_address_details' => 'string|nullable',
                            'sources' => 'string|nullable',        
                        ]);
                        
                        $user_id['user_id'] = auth()->id();

                        $address = $user_id + $address; // add at start of array the user_id value for each address using array union(+)

                        // dd($address);

                        $inputtedAddress = Address::create($address);
                        $person->addresses()->attach($inputtedAddress);

                    } // end of foreach loop          

                });

                if ($request->source == "21"){
                    return redirect('home')->with('success', 'Address(es) stored successfully');
                }else{
                    return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', 'Address(es) stored successfully');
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
    public function edit(Address $address)
    {
        return view('admin.address-admin.edit', ['address' => $address]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Address $address)
    {
        
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $formFields = $request->validate([
                    
                    'start_date' => 'date|nullable',
                    'end_date' => 'date|nullable',
                    'building_name' => 'string|nullable',
                    'number_road_name' => 'string',
                    'village_area_of_town' => 'string|nullable',
                    'town_city' => 'string',
                    'county_state' => 'string|nullable',
                    'postal_code' => 'string|nullable',
                    'country' => 'string',
                    'landline_telephone' => 'string|nullable',
                    'mobile_telephone' => 'string|nullable',
                    'email'  => 'email:rfc,dns|nullable',
                    'other_address_details' => 'string|nullable',
                    'sources' => 'string|nullable', 
        
                ]);
        
                $address->update($formFields);
        
                return back()->with('success', 'Address updated successfully');
                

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
    public function destroy(Address $address)
    {
        
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                DB::transaction(function () use ($address){
                    $address->people()->detach();
                    $address->delete();
                });
                // $address->delete();
                return redirect('/home')->with('success', 'Address deleted successfully');
            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }
        
    }
}
