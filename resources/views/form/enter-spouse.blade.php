<x-layout.guest>

    <x-slot name="title">  
        Enter A Spouse or Partner
    </x-slot>


    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Entry of a Spouse or Partner</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="italic text-center mt-6 px-4">The next step is to enter whether the family member had a spouse or partner into the system.  When you have submitted the details on the spouse/partner, we will ask you if you would also like to add some brief details of the couple's children.</p>
            </div>
        </div>

        <form action="upload.php" method="post" enctype="multipart/form-data"> 
        {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
        <div class=" mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <h2 class="text-2xl font-semibold">Enter a spouse/partner </h2>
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
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name" required>
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name" required>
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4"> 
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Middle names" aria-label="Middle names">
            </div>                      
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Previous or maiden name" aria-label="Previous or maiden name">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Second previous name" aria-label="Second previous name">
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
            <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Nickname e.g. Bob, Liz" aria-label="Nickname">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label for="gender" class="px-2">Gender:</label>
                    <select id="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
            </div>                           
        </div>

        <div class="mt-8 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <p class="pl-2 underline decoration-solid font-semibold">Type of Relationship</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <label class="">
                    <input type="radio" value=""/>
                    <span class="ml-1">Spouse</span>
                </label>
                <label class="">
                    <input type="radio" value=""/>
                    <span class="ml-1">Civil Partner</span>
                </label>
                <label class="">
                    <input type="radio" value=""/>
                    <span class="ml-1">Long term relationship</span>
                </label>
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
                <label class="px-2 italic text-sm" for="d_o_m" >(if only year known, use 1st Jan)</label>
                <input type="date" class="" id="d_o_m"  aria-describedby="Date of Marriage">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label class="px-2 italic text-sm" for="d_o_div" ><span class="">(if only year known, use 1st Jan)</label>
                <input type="date" class="" id="d_o_div"  aria-describedby="Date of Divorce">
            </div>                           
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4"> 
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Marriage/Civil Partnership" aria-label="Middle names">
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
            
                <input type="date" class="pl-2" id="d_o_b"  aria-describedby="Date of Birth">
            
            </div>                                                
            <div class="col-start-7 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Birth" aria-describedby="Place of Birth">
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <label class="px-2" for="d_o_d" >Date of Death <span class="italic text-sm">(if only year known, use 1st Jan)</span></label>
                <input type="date" class="" id="d_o_d"  aria-describedby="Date of Death">                               
            </div>
            <div class="col-start-7 col-span-5 ...">
            <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Death" aria-describedby="Place of Death">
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
            <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father first name" aria-label="Father first name">
            </div>
            <div class="col-start-7 col-span-5 ...">
            <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father last name" aria-label="Father last name">
            </div>
        </div>
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother first name" aria-label="Mother first name">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother last name" aria-label="Mother last name">
            </div>
        </div>

        <div class="mt-8 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <p class="pl-2 underline decoration-solid font-semibold">Additional Information</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Qualifications and medals" aria-label="Qualifications">
            </div> 
            <div class="col-start-7 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country of domicile" aria-label="Country of domicile">
            </div>         
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Occupation 1" aria-label="Occupation 1">
            </div> 
            <div class="col-start-7 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Occupation 2" aria-label="Occupation 2">
            </div> 
        </div>
        
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Occupation 3" aria-label="Occupation 4">
            </div> 
            <div class="col-start-7 col-span-5 ...">
                <textarea  class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Other Occupations" aria-label="Other Occupations"></textarea>
            </div> 
        </div>

        <div class="mt-10 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ..."> 
                <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" placeholder="Comment or additional information" aria-label="Comment"></textarea>                        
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
                    <input type="file" name="uploadImage" id="uploadImage">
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
            <div class="col-start-2 col-span-10 ..."> 
                <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" placeholder="Please give as much information as possible on your sources e.g. Birth/Marriage/Death Certificates, other documents, archives and records, census, interviews." aria-label="Sources"></textarea>                        
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <p class="text-base italic">Submit this person, then next you will have an opportunity to add one or more of the couple's children.</p>                         
            </div>
            <div class="col-start-7 col-span-5 ...">
                <button type="submit" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
            </div>
        </div>
    
        </form>

        <div class="mb-10"></div>

    </x-slot>

</x-layout.guest>