
    <div id="address-container">
        {{-- ADDRESS 1 --}}
        <div class=" mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <h2 class="text-2xl font-semibold">Address 1 </h2>
                <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
            </div>
        </div>
    
        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ..."> 
                <label class="px-2" for="start_date" >Start Date <span class="italic text-sm">(at address; use 1st Jan if only year known)</span></label>                      
                <input type="date" name="addresses[1][start_date]" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date at this address">
            </div>
            <div class="col-start-2 col-span-5 ..."> 
                <label class="px-2" for="end_date" >End Date <span class="italic text-sm">(at address; use 1st Jan if only year known)</span></label>                      
                <input type="date" name="addresses[1][end_date]" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date at this address">
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">                       
                <input type="text" name="addresses[1][building_name]" id="building_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Building Name (please include if no street number)" aria-label="Building Name (please include if no street number)" >
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" name="addresses[1][number_road_name]" id="number_road_name" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Road or Street Number and Name *" aria-label="Road or Street Number and Name" required>
            </div> 
        </div>
        
        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">                       
                <input type="text" name="addresses[1][village_area_of_town]" id="village_area_of_town" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Village or Area of Town " aria-label="Village or Area of Town">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" name="addresses[1][town_city]" id="town_city" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Town or City *" aria-label="Town or City" required>
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">                       
                <input type="text" name="addresses[1][county_state]" id="county_state" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="County or State" aria-label="County or State">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" name="addresses[1][postal_code]" id="postal_code" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Postcode or ZIP " aria-label="Postcode or ZIP">
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">                       
                <input type="text" name="addresses[1][country]" id="country" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country *" aria-label="Country" required>
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="email" name="addresses[1][email]" id="email" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Email" aria-label="Email">
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">                       
                <input type="text" name="addresses[1][landline_telephone]" id="landline_telephone" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Telephone - Landline" aria-label="Telephone - Landline">
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" name="addresses[1][mobile_telephone]" id="mobile_telephone" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Telephone - Mobile" aria-label="Telephone - Mobile">
            </div> 
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-10 ...">                       
                <textarea name="addresses[1][other_address_details]" id="other_address_details" class="w-full h-21 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Other address details" aria-label="Other address details"></textarea>
            </div>       
        </div> 

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-10 ...">                       
                <textarea name="addresses[1][sources]" id="sources" class="w-full h-21 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Sources" aria-label="Sources"></textarea>
            </div>       
        </div> 
        {{-- END OF ADDRESS 1 --}}
        
    </div>


    <div class="mt-10 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="text-base italic text-right me-8">Click here if you would like to add another address:</p>                         
        </div>
        <div class="col-start-7 col-span-5 ...">
            <a href="javascript:;" id="add-new-address" class="btn bg-khaki border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold">Add an Address</a>
        </div>
    </div>




    <div class="mt-10 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="text-base italic text-right me-8">Please enter these addresses:</p>                         
        </div>
        <div class="col-start-7 col-span-5 ...">
            <button type="submit" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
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


