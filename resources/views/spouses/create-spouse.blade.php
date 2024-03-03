<x-layout.guest>

    <x-slot name="title">  
        Enter A Spouse or Partner
    </x-slot>


    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-10">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Entry of a Spouse or Partner for {{ $full_name }}</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="italic text-center mt-6 px-4">The next step is to enter whether the family member had a spouse or partner into the system.  When you have submitted the details on the spouse/partner, we will ask you if you would also like to add some brief details of the couple's children.</p>
            </div>
        </div>

        <form action="{{ route('spouses.store', ['firstPersonId' => $firstPersonId, 'full_name' => $full_name]) }}" method="post" enctype="multipart/form-data"> 
            @csrf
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
                    <input type="text" name="title" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Title" aria-label="First name" >

                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>        
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" name="first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name" required>

                    @error('first_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name" required>

                    @error('last_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div> 
            </div> 

            <div class="mt-4 grid grid-cols-12 gap-4"> 
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="middle_names" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Middle names" aria-label="Middle names">

                    @error('middle_names')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>                      
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="previous_or_maiden_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Previous or maiden name" aria-label="Previous or maiden name">

                    @error('previous_or_maiden_name')
                        <p class="text-red-500 text-xs mt-1"> {{ $message }}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="previous_name2" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Second previous name" aria-label="Second previous name">

                    @error('previous_name2')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="nickname" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Nickname e.g. Bob, Liz" aria-label="Nickname">

                    @error('nickname')
                            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>

                <div class="col-start-7 col-span-5 ...">
                    <label for="gender" class="px-2">Gender:</label>
                    <select id="gender" name="gender" >
                        <option value="not specified" select>Not specified</option>
                        <option value="male" {{ old('Male') == "Male" ? 'selected' : ''}}>Male</option>
                        <option value="female" {{ old('Female') == "Female" ? 'selected' : ''}}>Female</option>
                        <option value="other" {{ old('Other') == "Other" ? 'selected' : ''}}>Other</option>
                    </select>

                    @error('gender')
                        <p class="text-red-500 text-xs mt-1">{{$message}}"></p>
                    @enderror   </select>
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
                        <input type="radio" name="partner_type" value="Spouse"/>
                        <span class="ml-1">Spouse</span>
                    </label>
                    <label class="">
                        <input type="radio" name="partner_type" value="Civil Partner"/>
                        <span class="ml-1">Civil Partner</span>
                    </label>
                    <label class="">
                        <input type="radio" name="partner_type" value="Long term relationship"/>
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
                    <input type="date" name="date_of_marriage" class="" id="d_o_m" aria-describedby="Date of Marriage">

                    @error('d_o_m')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <label class="px-2 italic text-sm" for="d_o_div" ><span class="">(if only year known, use 1st Jan)</label>
                    <input type="date" name="date_of_divorce" class="" id="d_o_div"  aria-describedby="Date of Divorce">

                    @error('d_o_div')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>                           
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4"> 
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="place_of_marriage" id="place_of_marriage" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Marriage/Civil Partnership" aria-label="Place of Marriage/Civil Partnership">

                    @error('place_of_marriage')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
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
                    <input type="date" name="date_of_birth" class="pl-2" id="d_o_b"  aria-describedby="Date of Birth" required>

                    @error('d_o_b')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror                
                </div>                                                
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="place_of_birth" id="place_of_birth" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Birth" aria-describedby="Place of Birth">

                    @error('place_of_birth')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <label class="px-2" for="d_o_d" >Date of Death <span class="italic text-sm">(if only year known, use 1st Jan)</span></label>
                    <input type="date" name="date_of_death" class="" id="d_o_d"  aria-describedby="Date of Death">
                    
                    @error('d_o_d')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="place_of_death" id="place_of_death" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Death" aria-describedby="Place of Death">

                    @error('place_of_death')
                            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-8 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Parents</p>
                </div>
            </div>

            <div class=" grid grid-cols-12 gap-4"> 
                <div class="col-start-7 col-span-5 ...">
                    <input type="radio" name="adopted" id="adopted" value="">
                    <label class="px-2"   for="adopted">Click button if adopted by parents</label><br>

                    @error('adopted')
                            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>                       
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="father_first_name" id="father_first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father first name" aria-label="Father first name">

                    @error('father_first_name')
                                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="father_last_name" id="father_last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father last name" aria-label="Father last name">

                    @error('father_last_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="mother_first_name" id="mother_first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother first name" aria-label="Mother first name">

                    @error('mother_first_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="mother_last_name" id="mother_last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother last name" aria-label="Mother last name">

                    @error('mother_last_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Additional Information</p>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="qualifs_medals" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Qualifications and medals" aria-label="Qualifications">
                </div> 
                <div class="col-start-7 col-span-5 ...">
                    <p  class="w-full h-7 px-3 text-sm italic" >Give the initials of qualifications and medals here.  If they are less well-known or non-UK please give details in 'Comment and Additional Information' below.</p>
                </div>         
            </div>

            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="country_of_domicile" id="country_of_domicile" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country of domicile" aria-label="Country of domicile">

                    @error('country_of_domicile')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div> 
                <div class="col-start-7 col-span-5 ...">
                    <p  class="w-full h-7 px-3 text-sm italic" >Give the principal country of domicile here.  You will have the opportunity later to add address details using a dedicated form.</p>
                </div> 
            </div>
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="principal_occupation" id="principal_occupation" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Principal Occupation" aria-label="Principal Occupation">

                    @error('principal_occupation')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div> 
                <div class="col-start-7 col-span-5 ...">
                    <p  class="w-full h-7 px-3 text-sm italic">Give the principal occupation here if known.  You will also have the opportunity later to add more details about occupations using a dedicated form.</p>
                </div> 
            </div>

            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-10 ..."> 
                    <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" name="comment" id="comment" placeholder="Comment or additional information" aria-label="Comment"></textarea> 
                    
                    @error('comment')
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
                        <label class="pl-3" for="fileToUpload">Upload a document: </label>                               
                        <input type="file" name="fileToUpload2" id="fileToUpload2"> 
                        
                        @error('fileToUpload2')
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
                        <label class="pl-3" for="uploadImage">Upload an image: </label>
                        <input type="file" name="uploadImage_2" id="uploadImage2">

                        @error('uploadImage2')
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