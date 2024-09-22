<?php

namespace App\Http\Controllers\Admin;

use Exception;
use App\Models\Person;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

// CHECK

class DocumentAdminListController extends Controller
{
    /**
     * Show a list of all of the application's documents.
     */
    public function index()
    { 
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $documents = Document::with('people')->get();              
                    
                return view( 'admin.document-admin.document-admin-list', ['documents' => $documents]);

            } else { 
                return view('/home');
            }
        } catch (Exception $ex){
            return $ex;
        }                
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

                    $enteredDocuments = $request->documents;  // Get just the documents (the name of the parent array) information from the $request

                    foreach($enteredDocuments as $document){ 

                        $validatedDocument = Validator::make($document, [
                            'user_id' => 'string|nullable',
                            'uploaded_file_path' => 'string|nullable',
                            'sources' => 'string|nullable',           
                        ]);
                        
                        $user_id['user_id'] = auth()->id();

                        $document = $user_id + $document; // add at start of array the user_id value for each document using array union(+)

                        // dd($document);

                        $inputtedDocument = Document::create($document);
                        $person->documents()->attach($inputtedDocument);

                    } // end of foreach loop          

                });

                if ($request->source == "21"){
                    return redirect('admin/dashboard')->with('success', 'Document(es) stored successfully');
                }else{
                    return redirect()->route('selectNextEntries.show', ['first_name' => $first_name, 'last_name' => $last_name ])->with('success', 'Document(es) stored successfully');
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
    public function edit(Document $document)
    {
        return view('admin.document-admin.edit', ['document' => $document]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Document $document)
    {
        
        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){

                $formFields = $request->validate([
                    
                    'user_id' => 'string|nullable',
                    'doc_title' => 'string|nullable', 
                    'uploaded_file_path' => 'string|nullable',
                    'doc_source' => 'string|nullable',   
        
                ]);
        
                $document->update($formFields);
        
                return back()->with('success', 'Document updated successfully');                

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
    public function destroy(Document $document)
    {
        $file_path = 'uploaded_files/' . $document->uploaded_file_path;
        // dd($file_path);

        try{
            $isAdmin = Auth::user()->isAdmin;
            if ( $isAdmin == 1){
                DB::transaction(function () use ($document, $file_path){
                    File::delete($file_path);
                    $document->people()->detach();
                    $document->delete();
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
