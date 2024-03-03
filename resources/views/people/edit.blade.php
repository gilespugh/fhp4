<x-layout.guest>
    <x-slot name="title">
        Show All
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Edit a Database Entry</h1>
        </div>

        <div class="mt-4 text-center text-xl">
            @include('partials._success-message')
        </div>

    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">
                <p class="italic text-center mt-6 px-4">This page is to edit the entry of a family member into the system. </p>
                <p class="italic text-center px-4"></p>
            </div>
        </div>

        <form method="POST" action="{{ route('people.update', [$person->id]) }}" name="person" enctype="multipart/form-data">
            {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
            @csrf
            @method('PUT')
            <div class=" mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <h2 class="text-2xl font-semibold">Edit a family member </h2>
                    <p class="italic">Fields marked with <span class="text-red-500">*</span> remain required</p>
                </div>
            </div>
    
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="pl-2 underline decoration-solid font-semibold">Names</p>
                </div>
            </div>
    
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="title" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Title" aria-label="Title" value="{{$person->title}}" required>
    
                    @error('title')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
    
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name" value="{{$person->first_name}}" required>
    
                    @error('first_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name" value="{{$person->last_name}}" required>
    
                    @error('last_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="middle_names" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Middle names" aria-label="Middle names" value="{{$person->middle_names}}">
    
                    @error('middle_names')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
    
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="previous_or_maiden_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Previous or maiden name" aria-label="Previous or maiden name" value="{{$person->previous_or_maiden_name}}">
    
                    @error('previous_or_maiden_name')
                        <p class="text-red-500 text-xs mt-1"> {{ $message }}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="previous_name2" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Second previous name" aria-label="Second previous name" value="{{$person->previous_name2}}">
    
                    @error('previous_name2')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="nickname" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Nickname e.g. Bob, Liz" aria-label="Nickname" value="{{$person->nickname}}">
    
                    @error('nickname')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
    
                <div class="col-start-7 col-span-5 ...">
                    <label for="gender" class="px-2">Gender:</label>
                    <select id="gender" name="gender" >
                        <option value="not specified" select>Not specified</option>
                        <option value="male" {{ $person->gender == "male" ? 'selected' : ''}}>Male</option>
                        <option value="female" {{ $person->gender == "female" ? 'selected' : ''}}>Female</option>
                        <option value="other" {{ $person->gender == "other" ? 'selected' : ''}}>Other</option>
                    </select>
    
                    @error('gender')
                        <p class="text-red-500 text-xs mt-1">{{$message}}"></p>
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
                    <label class="pl-2" for="d_o_b">Date of Birth <span class="text-red-500">*</span> <span class="italic text-sm">(if only year known, use 1st Jan)</span></label>
                    <input type="date" name="date_of_birth" class="pl-2" id="d_o_b" aria-describedby="Date of Birth" value="{{$person->date_of_birth}}">
    
                    @error('date_of_birth')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
    
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="place_of_birth" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Birth" aria-describedby="Place of Birth" value="{{$person->place_of_birth}}">
    
                    @error('place_of_birth')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
    
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <label class="px-2" for="d_o_d">Date of Death <span class="italic text-sm">(if only year known, use 1st Jan)</span></label>
                    <input type="date" name="date_of_death" class="" id="d_o_d" aria-describedby="Date of Death" value="{{$person->date_of_death}}">
    
                    @error('date_of_death')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="place_of_death" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Death" aria-describedby="Place of Death" value="{{$person->place_of_death}}">
    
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
                    <input type="radio" id="adopted" name="adopted" value="{{$person->adopted}}">
                    <label class="px-2" for="adopted">Click button if adopted by parents</label><br>
    
                    @error('adopted')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
    
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="father_first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father first name" aria-label="Father first name" value="{{$person->father_first_name}}">
    
                    @error('father_first_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="father_last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Father last name" aria-label="Father last name" value="{{$person->father_last_name}}">
    
                    @error('father_last_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
    
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="mother_first_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother first name" aria-label="Mother first name" value="{{$person->mother_first_name}}">
    
                    @error('mother_first_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" name="mother_last_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Mother last name" aria-label="Mother last name" value="{{$person->mother_last_name}}">
    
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
                    <input type="text" name="qualifs_medals" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Qualifications and medals" aria-label="Qualifications" value="{{$person->qualifs_medals}}">
    
                    @error('qualifs_medals')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <p class="w-full h-7 px-3 text-sm italic">Give the initials of qualifications and medals here. If they are less well-known or non-UK please give details in 'Comment and Additional Information' below.</p>
                </div>
            </div>
    
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="country_of_domicile" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country of domicile" aria-label="Country of domicile" value="{{$person->country_of_domicile}}">
    
                    @error('country_of_domicile')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <p class="w-full h-7 px-3 text-sm italic">Give the principal country of domicile here. You will have the opportunity later to add address details using a dedicated form.</p>
                </div>
            </div>
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <input type="text" name="principal_occupation" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Principal Occupation" aria-label="Principal Occupation" value="{{$person->principal_occupation}}">
    
                    @error('principal_occupation')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <p class="w-full h-7 px-3 text-sm italic">Give the principal occupation here if known. You will also have the opportunity later to add more details about occupations using a dedicated form.</p>
                </div>
            </div>
    
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-10 ...">
                    <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" name="comment" placeholder="Comment or additional information" aria-label="Comment" >{{$person->comment}}</textarea>
    
                    @error('comment')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
    
            {{-- Uploads --}}
            <div class="mainupload mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <label class="pl-3" for="fileToUpload">Upload a document: </label>
                    <input type="file" name="fileToUpload" id="fileToUpload">
    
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
                        <input type="file" name="fileToUpload2" id="fileToUpload">
    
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
                    <input type="file" name="uploadImage" id="uploadImage">
    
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
                        <input type="file" name="uploadImage_2" id="uploadImage">
    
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
                    <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" rows="10" name="sources" placeholder="Source information." aria-label="Source information" > {{$person->sources}}</textarea>
    
                    @error('sources')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <p class="w-full h-8 px-3 py-2 text-sm italic text-gray-700 border rounded-lg" rows="10" name="sources" aria-label="Sources">Please add here source citations, HTTP links ( 'url' ), and as many references as possible to source documents and relate them to each input field. These include but are not limited to Birth/Marriage/Death Certificates, censuses, parish records, personal accounts etc.</p>
                </div>
            </div>
    
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="text-base ">Enter this person into the database by clicking Submit. You will next be able to choose to add one or more spouses, children, addresses and other occupations.</p>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="submit" name="" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
                </div>
            </div>
    
        </form>
    
        <div class="mb-10"></div>
    </x-slot>

</x-layout.guest>