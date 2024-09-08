@props(['address'])

    <div id="address-container">

        <div class=" mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <h2 class="text-2xl font-semibold">Address </h2>
                <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
            </div>
        </div>
    
        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ..."> 
                <label class="px-2" for="start_date" ><span class="font-bold">Start Date</span> <span class="italic text-sm">(at address; use 1st Jan if only year known)</span></label> 
                {{-- <p class="px-4 italic"> Currently recorded date: <span class="font-bold  text-red-600"> {{date('d/m/Y', strtotime($address->start_date)) }} </span></p>
                <p class="px-4 italic">Enter a changed date below: </p>                      --}}
                <input type="date" name="start_date" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date at this address" value="{{ $address->start_date }}" > 
            </div>
            <div class="col-start-2 col-span-5 ..."> 
                <label class="px-2" for="end_date" ><span class="font-bold">End Date</span> <span class="italic text-sm">(at address; use 1st Jan if only year known)</span></label>
                {{-- <p class="px-4 italic"> Currently recorded date: <span class="font-bold  text-red-600"> {{ date('d/m/Y', strtotime($address->end_date)) }} </span></p>
                <p class="px-4 italic">Enter a changed date below: </p>                        --}}
                <input type="date" name="end_date" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date at this address" value="{{ $address->end_date }}"> 
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">
                <label for="building_name" class="px-2 text-bold"><span class="font-bold">Building Name</span> (please include if no street number) </label>                        
                <input type="text" name="building_name" id="building_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Building Name (please include if no street number)" aria-label="Building Name (please include if no street number)" value=" {{$address->building_name}} ">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label for="number_road_name" class="px-2 text-bold"><span class="font-bold">Road or Street Number and Name</span> <span class="text-red-500">*</span> </label>
                <input type="text" name="number_road_name" id="number_road_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Road or Street Number and Name *" aria-label="Road or Street Number and Name" value=" {{$address->number_road_name}} " required>
            </div> 
        </div>
        
        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">
                <label for="village_area_of_town" class="px-2 text-bold"><span class="font-bold">Village or Area of Town </span></label>                       
                <input type="text" name="village_area_of_town" id="village_area_of_town" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Village or Area of Town " aria-label="Village or Area of Town" value=" {{$address->village_area_of_town}} ">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label for="town_city" class="px-2 text-bold"><span class="font-bold">Town or City</span> <span class="text-red-500">*</span> </label>
                <input type="text" name="town_city" id="town_city" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Town or City *" aria-label="Town or City" value=" {{$address->town_city}} " required>
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ..."> 
                <label for="county_state" class="px-2 text-bold"><span class="font-bold">County or State </span></label>                      
                <input type="text" name="county_state" id="county_state" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="County or State" aria-label="County or State" value=" {{$address->county_state}} " >
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label for="postal_code" class="px-2 text-bold"><span class="font-bold">Postcode or ZIP </span></label>
                <input type="text" name="postal_code" id="postal_code" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Postcode or ZIP " aria-label="Postcode or ZIP" value=" {{$address->postal_code}} " >
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ..."> 
                <label for="country" class="px-2 text-bold"><span class="font-bold">Country</span> <span class="text-red-500">*</span> </label>                      
                <input type="text" name="country" id="country" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country *" aria-label="Country" value=" {{$address->country}} " required>
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label for="email" class="px-2 text-bold"><span class="font-bold">Email</span> </label>
                <input type="email" name="email" id="email" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Email" aria-label="Email" value=" {{$address->email}} " >

                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                @enderror

            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ..."> 
                <label for="landline_telephone" class="px-2 text-bold"><span class="font-bold">Telephone - Landline </span></label>                      
                <input type="text" name="landline_telephone" id="landline_telephone" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Telephone - Landline" aria-label="Telephone - Landline" value=" {{$address->landline_telephone}} " >
            </div>
            <div class="col-start-7 col-span-5 ...">
                <label for="mobile_telephone" class="px-2 text-bold"><span class="font-bold">Telephone - Mobile </span></label>
                <input type="text" name="mobile_telephone" id="mobile_telephone" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Telephone - Mobile" aria-label="Telephone - Mobile" value=" {{$address->mobile_telephone}} " >
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-10 ..."> 
                <label for="other_address_details" class="px-2 text-bold"><span class="font-bold">Other address details </span></label>                      
                <textarea name="other_address_details" id="other_address_details" class="w-full h-21 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Other address details" aria-label="Other address details"  >{{$address->other_address_details}}</textarea>
            </div>       
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-10 ..."> 
                <label for="sources" class="px-2 text-bold"><span class="font-bold">Sources </span></label>                      
                <textarea name="sources" id="sources" class="w-full h-21 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="sources" aria-label="Sources"  >{{$address->sources}}</textarea>
            </div>       
        </div> 
        
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif


