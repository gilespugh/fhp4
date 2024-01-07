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
    <div class="col-start-3 col-span-4 ... ">            
        <p class="text-center px-4">The next step is to enter whether the family member had a spouse or partner into the system.  When you have submitted the details on the spouse/partner, we will ask you if you would also like to add some brief details of the couple's children.</p>
    </div>

    <form action="upload.php" method="post" enctype="multipart/form-data"> 
    {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
        <div class=" mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <h2 class="text-2xl font-semibold">Enter a family member </h2>
                <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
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
            <div class="col-start-7 col-span-5 ...">
                <input type="radio" id="adopted" name="adopted" value="">
                <label class="px-2"   for="adopted">Click button if adopted by parents</label><br>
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
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ..."> {{-- Textarea needs investigating --}}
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
        
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <p class="text-base">Enter this person, you will next have an opportunity to add one or more spouses and one or more children.</p>                         
            </div>
            <div class="col-start-7 col-span-5 ...">
                <button type="submit" class="px-6 h-10 bg-khaki border-2 border-red-400 text-yellow-500 hover:text-yellow-200 font-semibold uppercase rounded-full">Submit</button>
            </div>
        </div>

    </form>

    <div class="mb-10"></div>


    
    <x-slot name="content">

    <h2 class="mt-4">Add a spouse or partner</h2> 
        <form class="row g-3">
            <div class="row">
                <div class="col">
                    <input type="text" class="form-control" placeholder="First name *" aria-label="First name " required>
                </div>
                <div class="col">
                    <input type="text" class="form-control" placeholder="Last name *" aria-label="Last name *" required>
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                <input type="text" class="form-control" placeholder="Middle names" aria-label="Middle names">
                </div>
                <div class="col-6 pt-2">
                    <input type="radio" id="adopted" name="adopted" value="">
                    <label class="px-2"   for="adopted">Click button if adopted by parents</label><br>
                </div>                       
            </div>
            <div class="row">
                <div class="col">
                <input type="text" class="form-control" placeholder="Previous or maiden name" aria-label="Previous or maiden name">
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Second previous name" aria-label="Second previous name">
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                <input type="text" class="form-control" placeholder="Nickname e.g. Bob, Liz" aria-label="Nickname">
                </div>
                <div class="col-6 pt-2">
                    <label for="gender" class="px-2">Gender:</label>
                        <select id="gender">
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            <option value="other">Other</option>
                        </select>
                </div>                       
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="row">
                        <div class="col-8 ">
                            <label class="px-2" for="d_o_b" >Date of Birth <sup>*</sup> <i>(if only year known use 1st Jan)</i></label>
                        </div>
                        <div class="col-4 ">
                            <input type="date" class="form-control" id="d_o_b"  aria-describedby="Date of Birth">
                        </div>
                    </div>                       
                </div>
                <div class="col ">
                <input type="text" class="form-control" placeholder="Place of Birth" aria-describedby="Place of Birth">
                </div>
            </div>
            <div class="row">
                <div class="col-6">
                    <div class="row">
                        <div class="col-8 ">
                            <label class="px-2" for="d_o_d" >Date of Death <i>(if only year known use 1st Jan)</i></label>
                        </div>
                        <div class="col-4 ">
                            <input type="date" class="form-control" id="d_o_d"  aria-describedby="Date of Death">
                        </div>
                    </div>    
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Place of Death" aria-label="Place of Death">
                </div>
            </div>
            <div class="row">
                <div class="col">
                <input type="text" class="form-control" placeholder="Father first name" aria-label="Father first name">
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Father last name" aria-label="Father last name">
                </div>
            </div>
            <div class="row">
                <div class="col">
                <input type="text" class="form-control" placeholder="Mother first name" aria-label="Mother first name">
                </div>
                <div class="col">
                <input type="text" class="form-control" placeholder="Mother last name" aria-label="Mother last name">
                </div>
            </div>
            <div class="row">
                <div class="col"> {{-- Textarea needs investigating --}}
                    <input type="textarea" class="form-control" placeholder="Comment or additional information"  rows="20"  aria-label="Comment">
                </div>
            </div>

        {{-- Uploads --}}
            <div class="ms-5">
                <div class="mainupload row pt-3">
                    <div class="col-3">
                        <label class="bg-primary text-light px-3" for="fileToUpload">Upload a document: </label>
                    </div>
                    <div class="col-4">
                        <input type="file"  name="fileToUpload" id="fileToUpload">
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-success btn-doc-add"> Add another document</button>
                    </div>
                    <div class="col-2">
                    </div>
                </div>

                <div class="clone row pt-2" style="display: none">                         
                    <div class="duplicate">
                        <div class="row py-2">
                            <div class="col-3" >
                                <label class="bg-primary text-light px-3" for="fileToUpload">Upload a document: </label>
                            </div>
                            <div class="col-4">    
                                <input type="file" name="fileToUpload" id="fileToUpload">
                            </div>
                            <div class="col-3">
                                <button type="button" class="btn btn-danger btn-doc-remove "> Remove </button>                        
                            </div>
                            <div class="col-2">
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>

            <div class="ms-5">
                <div class="imageupload row pt-3">
                    <div class="col-3">
                        <label class="bg-primary text-light px-3" for="uploadImage">Upload an image: </label>
                    </div>
                    <div class="col-4">
                        <input type="file"  name="uploadImage" id="uploadImage">
                    </div>
                    <div class="col-3">
                        <button type="button" class="btn btn-success btn-image-add"> Add another image</button>
                    </div>
                    <div class="col-2">
                    </div>
                </div>
                
                <div class="imageclone pt-2" style="display: none">
                    <div class="image_duplicate">
                        <div class="row py-2">                        
                            <div class="col-3 ">
                                <label class="bg-primary text-light px-3" for="uploadImage">Upload an image: </label>
                            </div>
                            <div class="col-4">
                                <input type="file" name="uploadImage" id="uploadImage">
                            </div>
                            <div class="col-3">
                                <button type="button" class="btn btn-danger btn-image-remove"> Remove </button>
                            </div>
                            <div class="col-2">
                            </div>
                        </div>
                    </div>                   
                </div>
            </div>
        </form>
    </x-slot>

</x-layout.guest>