<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\Document;
use Illuminate\Http\Request;


class DocumentController extends Controller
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
        $person = Person::where([['first_name', $request->first_name], ['last_name', $request->last_name]])->first();

        return view('documents.create',[ 
            'person' => $person,           
            'person_id' => $person->id,
            
        ]);
            
    }

    /**
     * Show the form for creating a new resource.
     */
    public function createWithinPerson(Request $request)
    { 
        $person = Person::find($request->person_id);

        return view('documents.createWithinPerson', [
            'person_id' => $person->id,            
            'full_name' => $person->full_name,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name
        ]);                 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $person = Person::find($request->person_id);
        
        $request->validate([
            'uploaded_file' => 'required|file|max:10240',
            'doc_source' => 'string|nullable',
        ]);

        if($request->hasFile('uploaded_file')){
            
            //Rename to avoid name conflicts
            $originalFileName = $request->uploaded_file->getClientOriginalName();
            $uniqueFileName = time().rand(99, 9999).$originalFileName;

            $request->uploaded_file->move(public_path('uploaded_files'), $uniqueFileName);
           
            $document = Document::create([
                'user_id' => auth()->id(),
                'uploaded_file_path' => $uniqueFileName , 
                'doc_source' => $request->doc_source,
            ]);

            $document->people()->attach($person->id);
            $person->documents()->attach($document->id);
                
            if ($request->source == "21"){ // "21" indicates this is a one-off document entry
                return redirect('home')->with('success', 'Document stored successfully');

            }else{  // else means this is part of the selectNextEntries process
                return redirect()->route('selectNextEntries.show', [ 'person' => $person, 'first_name' => $person->first_name, 'last_name' => $person->last_name ])->with('success', 'Document stored successfully');  
            }

        }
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
