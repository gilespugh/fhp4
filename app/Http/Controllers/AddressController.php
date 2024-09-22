<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Person;
use App\Models\Address;
use Illuminate\Http\Request;
use App\Models\AddressPerson;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class AddressController extends Controller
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
        return view('addresses.create',[
            'people' => Person::where('first_name','=', request()->first_name)->where('last_name', request()->last_name)->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createWithinPerson()
    {    
        return view('addresses.createWithinPerson',[
            'people' => Person::where('first_name','=', request()->first_name)->where('last_name', request()->last_name)->get()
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

            $enteredAddresses = $request->addresses;  // Get just the addresses (the name of the parent array) information from the $request

            foreach($enteredAddresses as $address){ 

                $validatedAddress = Validator::make($address, [
                    'start_date' => 'date|before:today|nullable',
                    'end_date' => 'date|after:start_date|before:today|nullable',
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
          
    } // end of store method

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {  
        $first_name = $request->first_name;
        $last_name = $request->last_name;

        $person = Person::where('first_name','=', $first_name)->where('last_name', $last_name)->get();

        foreach($person as $p){
            $addresses = $p->addresses;
        }

        if(empty($addresses)){
            return redirect('home')->with('error', 'No addresses linked to: '  . $first_name . ' ' . $last_name );
        }
        
        return view('addresses.show', ['addresses' => $addresses, 'person' => $person]);  
                   
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Address $address, Person $person)
    {
        return view('addresses.edit', ['address' => $address, 'person' => $person]);    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Address $address)
    {
        if($address->user_id != auth()->id()) {
            // Ensure logged in user is the owner
            abort(403, 'Unauthorised Action');
        }

        $formFields = $request->validate([
            
            'start_date' => 'date|before:today|nullable',
            'end_date' => 'date|after:start_date|before:today|nullable',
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Address $address)
    {
        $address->delete();

        return back()->with('success', 'Address deleted successfully');
    }
}
