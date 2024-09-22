<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Person;
use Illuminate\Http\Request;

class ImageController extends Controller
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

        return view('images.create',[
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
        $full_name = $person->full_name;
        $person_id = $person->id;

        return view('images.createWithinPerson', [
            'person_id' => $person_id,            
            'full_name' => $full_name,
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
            'description' => 'required',
            'uploaded_image' => 'required|mimes:jpg,jpeg,png,pdf|max:10240',
            'img_source' => 'string|nullable',
        ]);

        if($request->hasFile('uploaded_image')){
            
            //Rename to avoid name conflicts
            $originalImageName = $request->uploaded_image->getClientOriginalName();
            $uniqueImageName = time().rand(99, 9999).$originalImageName;

            $request->uploaded_image->move(public_path('uploaded_images'), $uniqueImageName);
            
            $image = Image::create([
                'user_id' => auth()->id(),
                'description' => $request->description,
                'uploaded_image_path' => $uniqueImageName , 
                'img_source' => $request->img_source,
            ]);

            $image->people()->attach($person->id);
            
            if ($request->source == "21"){ 
                // "21" indicates this is a one-off image entry
                return redirect('home')->with('success', 'Image stored successfully');

            }else{  // else means this is part of the selectNextEntries process
                return redirect()->route('selectNextEntries.show', [ 'person' => $person, 'first_name' => $person->first_name, 'last_name' => $person->last_name ])->with('success', 'Image stored successfully');  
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
