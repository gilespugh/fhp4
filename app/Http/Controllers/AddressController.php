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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::transaction(function () use($request) {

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
                ]);
                
                $inputtedAddress = Address::create($address);

                $lastInsertedID = $inputtedAddress->id;

                DB::table('address_people')->insert([

                    'address_id' => $lastInsertedID,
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
            
            return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', 'Address(es) stored successfully');

        });
          
    } // end of store method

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
