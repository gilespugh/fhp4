<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PersonController extends Controller
{
    /**
     * Show a list of all of the application's people.
     */
    public function index() //: View
    {
        // $people = DB::table('people')->get();
        // return view('people.index', ['people' => $people]);

        // foreach ($people as $person) {
        //     echo $person->name;
        // }
        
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
        $person = new Person([

            'title' => request()->get('person', ''),
            'first_name' => request()->get('person', ''),
            'last_name' => request()->get('person', ''),
            'middle_names' => request()->get('person', ''),
            'previous_or_maiden_names' => request()->get('person', ''),
            'previous_name2' =>  request()->get('person', ''),
            'nickname' => request()->get('person', ''),
            'gender' =>  request()->get('person', ''),
            'date_of_birth' => request()->get('person', ''),
            'place_of_birth' => request()->get('person', ''),
            'date_of_death' => request()->get('person', ''),
            'place_of_death' => request()->get('person', ''),
            'adopted' => request()->get('person', ''),
            'father_first_name' => request()->get('person', ''),
            'father_last_name' => request()->get('person', ''),
            'mother_first_name' => request()->get('person', ''),
            'mother_last_name' => request()->get('person', ''),
            'father_id' => request()->get('person', ''),
            'mother_id'=> request()->get('person', ''),
            'qualifs_medals' => request()->get('person', ''),
            'country_of_domicile' => request()->get('person', ''),
            'comment' => request()->get('person', ''),

        ]);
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
