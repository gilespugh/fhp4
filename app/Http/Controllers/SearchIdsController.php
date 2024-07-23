<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchIdsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('searches.search-marriage-by-ids');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        //
    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        return view('searches.search-twoIds');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request)
    {
        $person = Person::where('first_name', request()->first_name_1)->where('last_name', request()->last_name_1)->first();
        // dump($person);

        $person_id = $person->id;
        // dump($person_id);

        $spouse = Person::where('first_name', $request->first_name_2)->where('last_name', $request->last_name_2)->first();
        // dump($spouse);

        $spouse_id = $spouse->id;
        // dump($spouse_id);
       
        $marriage = DB::table('marriage_people')
            ->where('person_id', $spouse_id)
            ->where('spouse_id', $person_id)
            ->first();
       
        if($marriage == null){
            $marriage = DB::table('marriage_people')
                ->where('person_id', $person_id)
                ->where('spouse_id', $spouse_id)
                ->first();
        }

        // dump($marriage_people);

        return view('marriage_people.edit', ['marriage_people' => $marriage, 'person' => $person, 'spouse' => $spouse]);
        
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
