<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Image;
use App\Models\Person;
use App\Models\Document;
use App\Models\Occupation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class OccupationAdminListController extends Controller
{
    /**
     * Show a list of all of the application's occupations.
     */
    public function index()
    { 
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                //WIP
                $occupations = Occupation::get(); 
                // dd($occupations);
                return view( 'admin.occupation-admin.occupation-admin-list', ['occupations' => $occupations]);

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
        return view('admin.occupation-admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Person $person, Occupation $occupation)
    {
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                DB::transaction(function () use($request, $person, $occupation) {

                    $validator = Validator::make($request->all(), [
                        'occupations.*.role' => 'required|string',
                        'occupations.*.organisation'  => 'string|nullable',
                        'occupations.*.comments' => 'string|nullable',
                        'occupations.*.start_date' => 'date|nullable',
                        'occupations.*.end_date' => 'date|nullable',
        
                    ]);
        
                    $enteredOccupations = $request->occupations;  // Get just the occupations information from the create $request
        
                   
        
                    foreach($enteredOccupations as $occupation){ 
        
                        $relatedPerson = array('person_id' => $person->id);
                        
                       
                        $occupationAndPerson = $relatedPerson + $occupation; // add at start of array the person_id value for each occupation using array union(+)
        
                        $user_id['user_id'] = auth()->id();
        
                        $occupationAndPerson = $user_id + $occupationAndPerson; // add at start of array the user_id value for each occupation using array union(+)
                        
                        Occupation::create($occupationAndPerson);
                        // $person->occupation()->create($occupationAndPerson); //check if person_id superflous fi using this formulation
                                    
                    } // end of foreach loop
         

                    $formFields['user_id'] = auth()->id();

                    $person = Person::create($formFields);
                    $first_name = $person->first_name;
                    $last_name = $person->last_name;

                    $lastInsertedPersonID = $person->id;
                        
                    $data = $request->validate([
                        'documents.*.uploaded_file' => 'file|max:10240',
                    ]);

                    // $data['documents'];

                    // dump($data);
                    if(isset($data['documents'])){            
                    
                        foreach($data['documents'] as $aFile)
                        {
                            // dump($aFile);
                            // Rename
                            $originalFileName = $aFile['uploaded_file']->getClientOriginalName();
                            $uniqueFileName = time().rand(99, 9999).$originalFileName;

                            // Save File
                            $file_path = Storage::putFileAs('public/documents', $aFile['uploaded_file'], $uniqueFileName);

                            $document = Document::create(['uploaded_file_path' => $file_path]);
                            $lastInsertedDocumentID = $document->id;

                            DB::table('document_people')->insert([

                                'document_id' => $lastInsertedDocumentID,
                                'person_id' => $lastInsertedPersonID,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]); 
                        }
                    }

                    $image_data = $request->validate([
                        'images.*.uploaded_image' => 'file|max:10240',
                    ]);
                    
                    // $image_data['images'];

                    if(isset($image_data['images'])){             

                        foreach($image_data['images'] as $anImage)
                        {

                            // Rename for uniqueness
                            $originalImageName = $anImage['uploaded_image']->getClientOriginalName();
                            $uniqueImageName = time().rand(99, 9999).$originalImageName;

                            // Save File
                            $image_path = Storage::putFileAs('public/images', $anImage['uploaded_image'], $uniqueImageName);

                            $image = Image::create(['uploaded_image_path' => $image_path]);
                            $lastInsertedImageID = $image->id;

                            DB::table('image_people')->insert([

                                'image_id' => $lastInsertedImageID,
                                'person_id' => $lastInsertedPersonID,
                                'created_at' => Carbon::now(),
                                'updated_at' => Carbon::now(),
                            ]); 

                        }

                    } // end of image_data

                    return $person;
                
                }); // end of  DB::transaction

            return to_route('admin.dashboard')->with('success', 'Occupation stored successfully');
        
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
    public function edit(Occupation $occupationWithPerson)
    {
        return view('admin.occupation-admin.edit', ['occupationWithPerson' => $occupationWithPerson]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Occupation $occupationWithPerson)
    {
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

            $formFields = $request->validate([
                
                'person_id' => 'string|nullable',
                'role' => 'required|string',
                'organisation'  => 'string|nullable',
                'comments' => 'string|nullable',
                'start_date' => 'date|nullable',
                'end_date' => 'date|nullable',
            ]);

            $occupationWithPerson->update($formFields);

            return back()->with('success', 'Occupation edited successfully');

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
    public function destroy(Occupation $occupation)
    {
        // dd($occupation);
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                $occupation->delete();
                return redirect(route('admin.dashboard'))->with('success', 'Occupation deleted successfully');
            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }
        
    }
}
