<x-layout.guest>

    <x-slot name="title">  
        Address Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Entering an Address</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="italic text-center mt-6 px-4">Please enter one or more addresses for the person [name of person] you have entered into the database.</p>
            </div>
        </div>

        <form action="upload.php" method="post" enctype="multipart/form-data"> 
            {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
            <div class=" mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <h2 class="text-2xl font-semibold">Enter an address </h2>
                    <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
                </div>
            </div>


            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Building Name or Number *" aria-label="Building Name or Number" required>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Road or Street *" aria-label="Road or Street" required>
                </div> 
            </div>
            
            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Village or Area of Town " aria-label="Village or Area of Town" required>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Town or City *" aria-label="Town or City" required>
                </div> 
            </div> 

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="County or State" aria-label="County or State" required>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Postcode or ZIP *" aria-label="Postcode or ZIP" required>
                </div> 
            </div> 

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Country *" aria-label="Country" required>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="email" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Email" aria-label="Email" required>
                </div> 
            </div> 

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Telephone - Landline" aria-label="Telephone - Landline" required>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Telephone - Mobile" aria-label="Telephone - Mobile" required>
                </div> 
            </div> 

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-10 ...">                       
                    <textarea  class="w-full h-21 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Other address details" aria-label="Other address details" required></textarea>
                </div>
                
            </div> 

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ..."> 
                    <label class="px-2" for="start_date" >Start Date <span class="italic text-sm">(at address)</span></label>                      
                    <input type="date" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date at this address" required>
                </div>
                <div class="col-start-2 col-span-5 ..."> 
                    <label class="px-2" for="end_date" >End Date <span class="italic text-sm">(at address)</span></label>                      
                    <input type="date" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date at this address" required>
                </div>
            </div>
            
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="text-base italic">Enter this address, you will then have an opportunity to add another address if required.</p>                         
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="submit" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
                </div>
            </div>

        </form>

        <div class="mb-10"></div>
            
    </x-slot> 
    
</x-layout.guest>