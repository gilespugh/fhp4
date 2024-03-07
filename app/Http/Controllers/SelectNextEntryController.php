<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Request;
use App\Models\MarriagePerson;

class SelectNextEntryController extends Controller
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
    public function show(String $firstPersonId, String $full_name, $marriage = null )
    {
        dump($full_name, $firstPersonId);


        if($marriage){
            $firstPersonId = MarriagePerson::find('person_id');
            $full_name = Person::find('full_name')->where($firstPersonId);
        }

        dump($full_name, $firstPersonId);

        return view('form_navigation.select-next-entry')->with(['firstPersonId' => $firstPersonId])->with(['full_name' => $full_name]);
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
