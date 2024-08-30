<?php

namespace App\Http\Controllers\Admin;

use Exception;
use Carbon\Carbon;
use App\Models\Image;
use App\Models\Person;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PersonAdminListController extends Controller
{
    /**
     * Show a list of all of the application's people.
     */
    public function index()
    { 
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                $people = Person::orderBy('last_name', 'desc')->get();
                return view('admin.person-admin.person-admin-list', ['people' => $people]);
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

                DB::transaction(function () use($request, &$first_name, &$last_name, &$person) {
                            
                    $formFields = $request->validate([
                        'title' => 'string|nullable',
                        'first_name' => 'required|string|max:255',
                        'last_name' => 'required|string|max:255',
                        'middle_names' => 'string|nullable',
                        'previous_or_maiden_name' => 'string|nullable',
                        'previous_name2' => 'string|nullable',
                        'nickname' => 'string|nullable',
                        'gender' => 'string|nullable',
                        'date_of_birth' => 'required|before:today',
                        'place_of_birth' => 'string|nullable',
                        'date_of_death' => 'before:today|nullable',
                        'place_of_death'  => 'string|nullable',
                        'adopted' => 'boolean',
                        'father_first_name' => 'string|nullable|max:40',
                        'father_last_name' => 'string|nullable',
                        'mother_first_name' => 'string|nullable|max:40',
                        'mother_last_name' => 'string|nullable',
                        'father_id' =>'string|nullable',
                        'mother_id' =>'string|nullable',
                        'qualifs_medals' => 'string|nullable',
                        'country_of_domicile' => 'string|nullable|max:60',
                        'principal_occupation' => 'string|nullable|max:255',
                        'comment' => 'string|nullable',
                        'sources' => 'string|nullable',
                        'created_at' => 'date',
                        'updated_at' => 'date',
                    ]);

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

            return to_route('admin.dashboard', ['first_name' => $first_name, 'last_name' => $last_name  ])->with('success', 'Person stored successfully');
        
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
    public function edit(Person $person)
    {
        return view('admin.person-admin.edit', ['person' => $person]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Person $person)
    {
        // if($person->user_id != auth()->id()) {
        //     // Ensure logged in user is the owner
        //     abort(403, 'Unauthorised Action');
        // }
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

            $formFields = $request->validate([
                
                'title' => 'string|nullable',
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'middle_names' => 'string|nullable',
                'previous_or_maiden_name' => 'string|nullable',
                'previous_name2' => 'string|nullable',
                'nickname' => 'string|nullable',
                'gender' => 'string|nullable',
                'date_of_birth' => 'required|before:today',
                'place_of_birth' => 'string|nullable',
                'date_of_death' => 'before:today|nullable',
                'place_of_death'  => 'string|nullable',
                'adopted' => 'boolean',
                'father_first_name' => 'string|nullable|max:40',
                'father_last_name' => 'string|nullable',
                'mother_first_name' => 'string|nullable|max:40',
                'mother_last_name' => 'string|nullable',
                'father_id' =>'string|nullable',
                'mother_id' =>'string|nullable',
                'qualifs_medals' => 'string|nullable',
                'country_of_domicile' => 'string|nullable|max:60',
                'principal_occupation' => 'string|nullable|max:255',
                'comment' => 'string|nullable',
                'sources' => 'string|nullable',
                'created_at' => 'date',
                'updated_at' => 'date',
            ]);

            $person->update($formFields);
            return back()->with('success', 'Entry edited successfully');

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
    public function destroy(Person $person)
    {
        
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                DB::transaction(function () use ($person){
                    $person->addresses()->detach();
                    $person->documents()->detach();
                    $person->images()->detach();
                    $person->marriages()->detach();
                    $person->occupations()->delete();
                    $person->delete();
                });
                
                return redirect('/admin/dashboard')->with('success', 'Person deleted successfully');
            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }
        
    }
}
