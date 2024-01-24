<x-layout.guest>

    <x-slot name="title">  
        Person Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Entry of a Person</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="italic text-center mt-6 px-4">Thank you for coming to the page to enter a family member into the system. </p> <p class="italic text-center px-4">When you have submitted the details about this person, we will ask you if you would also like to add some brief details of the person's spouse(s)/partner(s), any children and other details.</p>
            </div>
        </div>

        <form action="{{ route('person.create') }}" name="person" method="post" enctype="multipart/form-data"> 
        {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
            <div class=" mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <h2 class="text-2xl font-semibold">Enter a family member </h2>
                    <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Names</p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" name="title" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Title" aria-label="First name" required>
                </div>
        
            </div>    
            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" name="first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name" required>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name" required>
                </div> 
            </div>                                       
            <div class="mt-4 grid grid-cols-12 gap-4"> 
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="middle_names" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Middle names" aria-label="Middle names">
                </div>                     
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="previous_or_maiden_names" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Previous or maiden name" aria-label="Previous or maiden name">
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="previous_name2" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Second previous name" aria-label="Second previous name">
                </div>
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                <input type="text" name="nickname" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Nickname e.g. Bob, Liz" aria-label="Nickname">
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <label for="gender" class="px-2">Gender:</label>
                        <select id="gender" name="gender" >
                            <option value="not specified" select>Not specified</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                </div>                       
            </div>

            <div class="mt-8 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Lifespan</p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <label class="pl-2" for="d_o_b" >Date of Birth <span class="text-red-500">*</span> <span class="italic text-sm">(if only year known, use 1st Jan)</span></label>
                
                    <input type="date" name="date_of_birth" class="pl-2" id="d_o_b"  aria-describedby="Date of Birth">
                
                </div>                                                
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="place_of_birth" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Birth" aria-describedby="Place of Birth">
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <label class="px-2" for="d_o_d" >Date of Death <span class="italic text-sm">(if only year known, use 1st Jan)</span></label>
                    <input type="date" name="date_of_death"class="" id="d_o_d"  aria-describedby="Date of Death">                               
                </div>
                <div class="col-start-7 col-span-5 ...">
                <input type="text" name="place_of_death" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Death" aria-describedby="Place of Death">
                </div>
            </div>

            <div class="mt-8 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Parents</p>
                </div>
            </div>

            <div class=" grid grid-cols-12 gap-4"> 
                <div class="col-start-7 col-span-5 ...">
                    <input type="radio" id="adopted" name="adopted" value="">
                    <label class="px-2"   for="adopted">Click button if adopted by parents</label><br>
                </div>                       
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                <input type="text" name="father_first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father first name" aria-label="Father first name">
                </div>
                <div class="col-start-7 col-span-5 ...">
                <input type="text" name="father_last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father last name" aria-label="Father last name">
                </div>

            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="mother_first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother first name" aria-label="Mother first name">
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="mother_last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother last name" aria-label="Mother last name">
                </div>
            </div>

            <div class="mt-8 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Additional Information</p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Qualifications and medals" aria-label="Qualifications">
                </div> 
                <div class="col-start-7 col-span-5 ...">
                    <p  class="w-full h-7 px-3 text-sm italic" name="">Give the initials of qualifications and medals here.  If they are less well-known or non-UK please give details in 'Comment and Additional Information' below.</p>
                </div>         
            </div>

            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country of domicile" aria-label="Country of domicile">
                </div> 
                <div class="col-start-7 col-span-5 ...">
                    <p  class="w-full h-7 px-3 text-sm italic" name="">Give the principal country of domicile here.  You will have the opportunity later to add address details using a dedicated form.</p>
                </div> 
            </div>
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Principal Occupation" aria-label="Principal Occupation">
                </div> 
                <div class="col-start-7 col-span-5 ...">
                    <p  class="w-full h-7 px-3 text-sm italic" name="">Give the principal occupation here if known.  You will also have the opportunity later to add more details about occupations using a dedicated form.</p>
                </div> 
            </div>

            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-10 ..."> 
                    <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" name="" placeholder="Comment or additional information" aria-label="Comment"></textarea>                        
                </div>
            </div>

        {{-- Uploads --}}
            <div class="mainupload mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">
                    <label class="pl-3" for="fileToUpload">Upload a document: </label>
                    <input type="file"  name="fileToUpload" id="fileToUpload">
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="button" class=" px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold rounded-full"> Add another document</button>
                </div>
            </div>

            <div class="clone mt-4 grid grid-cols-12 gap-4" style="display: none">                         
                <div class="duplicate">
                    <div class="col-start-2 col-span-5 ...">                            
                        <label class="pl-3" for="fileToUpload">Upload a document: </label>                               
                        <input type="file" name="fileToUpload" id="fileToUpload">                            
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
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="button" class="px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold rounded-full"> Add another image</button>
                </div>
            </div>
            
            <div class="imageclone pt-2" style="display: none">
                <div class="image_duplicate">
                    <div class="col-start-2 col-span-5 ...">                        
                        <label class="pl-3" for="uploadImage">Upload an image: </label>
                        <input type="file" name="uploadImage_2" id="uploadImage">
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
                    <input type="text" name="" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Links to sources" aria-label="Links to Sources">
                </div>
                <div class="col-start-7 col-span-5 ..."> 
                    <p class="w-full h-16 px-3 py-2 text-sm italic text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" rows="4" name=""  aria-label="">Please add any HTTP links to sources here.</p>                        
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" rows="10" name="" placeholder="Source information." aria-label="Source information"></textarea>
                </div>
                <div class="col-start-7 col-span-5 ..."> 
                    <p class="w-full h-8 px-3 py-2 text-sm italic text-gray-700 border rounded-lg" rows="10" name="" aria-label="Sources">Please add here source citations and as many references as possible to source documents that relate to each input field, such as Birth/Marriage/Death Certificates, censuses, parish records, personal accounts etc.</p>                        
                </div>
            </div>
            
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="text-base ">Enter this person into the database by clicking Submit.  You will next be able to choose to add one or more spouses, children, addresses and other occupations.</p>                         
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="submit" name="" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline" >Submit</button>
                </div>
            </div>

        </form>

        <div class="mb-10"></div>
        
    </x-slot> 

</x-layout.guest>
