<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Image;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

// CHECK

class ImageAdminListController extends Controller
{
    /**
     * Show a list of all of the application's documents.
     */
    public function index()
    { 
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $images = Image::with('people')->get();              
                    
                return view( 'admin.image-admin.image-admin-list', ['images' => $images]);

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

                    $enteredImages = $request->documents;  // Get just the documents (the name of the parent array) information from the $request

                    foreach($enteredImages as $image){ 

                        $validatedDocument = Validator::make($image, [
                            'user_id' => 'string|nullable',
                            'uploaded_image_path' => 'string|nullable',
                            'sources' => 'string|nullable',     
                        ]);
                        
                        $user_id['user_id'] = auth()->id();

                        $image = $user_id + $image; // add at start of array the user_id value for each image using array union(+)

                        // dd($image);

                        $inputtedDocument = Image::create($image);
                        $person->documents()->attach($inputtedDocument);

                    } // end of foreach loop          

                });

                if ($request->source == "21"){
                    return redirect('admin/dashboard')->with('success', 'Image(es) stored successfully');
                }else{
                    return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', 'Image(es) stored successfully');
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
    public function edit(Image $image)
    {
        return view('admin.image-admin.edit', ['image' => $image]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Image $image)
    {
        
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $formFields = $request->validate([
                    
                    'user_id' => 'string|nullable',
                    'description' => 'string|nullable',
                    'uploaded_image_path' => 'string|nullable',
                    'sources' => 'string|nullable',                     
        
                ]);
        
                $image->update($formFields);
        
                return back()->with('success', 'Image updated successfully');
                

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
    public function destroy(Image $image)
    {
        
        $file_path = 'uploaded_images/' . $image->uploaded_image_path;

        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                DB::transaction(function () use ($image, $file_path){
                    File::delete($file_path);
                    $image->people()->detach();
                    $image->delete();
                });                                                
                
                return redirect(route('admin.dashboard'))->with('success', 'Document deleted successfully');
            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }
    }
}

