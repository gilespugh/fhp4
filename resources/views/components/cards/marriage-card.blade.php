@props(['person', 'spouse'])

<div class=" mt-0 grid grid-cols-12 gap-4">
    <div class="col-start-2 col-span-10 ">       
        <p class="italic text-center mt-6 px-4">The couple are <span class="font-bold"> {{  $person->first_name . ' ' . $person->last_name }}</span>  and <span class="font-bold"> {{ $spouse->first_name. ' ' . $spouse->last_name }}</span>. Please enter the details of their marriage / relationship below. </p>
    </div>
</div>

<form action="{{ route('marriage_people.store') }}" method="post" enctype="multipart/form-data"> 
    @csrf
    
    <input type="text" name="person_id"  value="{{ $person->id }}"  hidden>

    @error('person_id')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror

    <input type="text" name="spouse_id"  value="{{ $spouse->id}}"  hidden>

    @error('spouse_id')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror

    <div class="mt-8 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 underline decoration-solid font-semibold">Type of Relationship</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <fieldset>
                
                    <input type="radio" name="partner_type" id="married" value="married" checked/>
                    <label for="long_term_relationship"class="ml-1">Married</label>
                
                    <input type="radio" name="partner_type" id="civil_partner" value="civil partner"/>
                    <label for="civil_partner"class="ml-1">Civil Partner</label>
                
                    <input type="radio" name="partner_type" id="long_term_relationship" value="long term relationship"/>
                    <label for="long_term_relationship" class="ml-1">Long term relationship</label>
               
            </fieldset>
        </div> 
        
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 underline decoration-solid" >Date of Marriage/ Civil Partnership/ Relationship Start</p>                
        </div>
        <div class="col-start-7 col-span-5 ...">
            <p class="pl-2 underline decoration-solid" >Date of Divorce/ Civil Partnership/ Relationship End</p>
        </div>                           
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <label class="px-2 italic text-sm" for="marriage_date" >(if only year known, use 1st Jan)</label>
            <input type="date" name="marriage_date" class="" id="marriage_date" aria-describedby="Date of Marriage">

            @error('marriage_date')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>

        <div class="col-start-7 col-span-5 ...">
            <label class="px-2 italic text-sm" for="divorce_date" ><span class="">(if only year known, use 1st Jan)</label>
            <input type="date" name="divorce_date" class="" id="divorce_date"  aria-describedby="Date of Divorce">

            @error('divorce_date')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>                           
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4"> 
        <div class="col-start-2 col-span-5 ...">
            <input type="text" name="marriage_location" id="marriage_location" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Marriage/Civil Partnership" aria-label="Place of Marriage/Civil Partnership">

            @error('marriage_location')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>                      
    </div>

{{-- Uploads --}}
    <div class="mainupload mt-4 grid grid-cols-12 gap-4">                    
        <div class="col-start-2 col-span-5 ...">
            <label class="pl-3" for="fileToUpload">Upload a document: </label>
            <input type="file"  name="fileToUpload" id="fileToUpload">

            @error('fileToUpload')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
        <div class="col-start-7 col-span-5 ...">
            <button type="button" class=" px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold rounded-full"> Add another document</button>
        </div>
    </div>

    <div class="clone mt-4 grid grid-cols-12 gap-4" style="display: none">                         
        <div class="duplicate">
            <div class="col-start-2 col-span-5 ...">                            
                <label class="pl-3" for="fileToUpload_2">Upload a document: </label>                               
                <input type="file" name="fileToUpload_2" id="fileToUpload_2"> 
                
                @error('fileToUpload_2')
                    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
            <div class="col-start-7 col-span-5 ...">
                <button type="button" class="px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold rounded-full"> Remove </button>                        
            </div>
        </div>                   
    </div>
    
    <div class="imageupload mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <label class="pl-3" for="uploadImage">Upload an image: </label>
            <input type="file"  name="uploadImage" id="uploadImage">

            @error('uploadImage')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
        <div class="col-start-7 col-span-5 ...">
            <button type="button" class="px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold rounded-full"> Add another image</button>
        </div>
    </div>
    
    <div class="imageclone pt-2" style="display: none">
        <div class="image_duplicate">
            <div class="col-start-2 col-span-5 ...">                        
                <label class="pl-3" for="uploadImage_2">Upload an image: </label>
                <input type="file" name="uploadImage_2" id="uploadImage_2">

                @error('uploadImage_2')
                    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                @enderror
            </div>
            <div class="col-start-7 col-span-5 ...">
                <button type="button" class="px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold rounded-full"> Remove </button>
            </div>
        </div>
    </div> 
    
    <div class="mt-8 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 underline decoration-solid font-semibold">Sources</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" rows="10" name="sources" id="sources" placeholder="Source information." aria-label="Source information"></textarea>

            @error('sources')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
        <div class="col-start-7 col-span-5 ..."> 
            <p class="w-full h-8 px-3 py-2 text-sm italic text-gray-700 border rounded-lg" rows="10" name="sources" aria-label="Sources">Please add here source citations, HTTP links ( 'url' ), and as many references as possible to source documents and relate them to each input field.  These include but are not limited to Birth/Marriage/Death Certificates, censuses, parish records, personal accounts etc.</p>                        
        </div>
    </div>
    
    <div class="mt-10 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="text-base ">Enter this marriage or partnership into the database by clicking Submit.  </p>                         
        </div>
        <div class="col-start-7 col-span-5 ...">
            <button type="submit" name="" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline" >Submit</button>
        </div>
    </div>

</form>

<div class="mb-10"></div>