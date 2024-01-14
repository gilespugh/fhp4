<x-layout.guest>

    <x-slot name="title">  
        Occupation Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Entering One or More Occupations</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="italic text-center mt-6 px-4">Please enter one or more occupations for the person [name of person] you have entered into the database.</p>
            </div>
        </div>

        <form action="upload.php" method="post" enctype="multipart/form-data"> 
            {{-- Adjust file name, see inter alia https://www.w3schools.com/php/php_file_upload.asp --}}
            <div class=" mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <h2 class="text-2xl font-semibold">Enter an Occupation </h2>
                    <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
                </div>
            </div>


            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ...">                       
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Occupation" aria-label="Occupation" >
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <input type="text" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Role" aria-label="Role" >
                </div> 
            </div>

            <div class="mt-4 grid grid-cols-12 gap-4">                    
                <div class="col-start-2 col-span-5 ..."> 
                    <label class="px-2" for="start_date" >Start Date <span class="italic text-sm">(if known)</span></label>                      
                    <input type="date" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date at this address" >
                </div>
                <div class="col-start-2 col-span-5 ..."> 
                    <label class="px-2" for="end_date" >End Date <span class="italic text-sm">(if known)</span></label>                      
                    <input type="date" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date at this address" >
                </div>
            </div>           
            
            
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="text-base italic">Enter this occupation, you will then have an opportunity to add another occupation if required.</p>                         
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="submit" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
                </div>
            </div>

        </form>

        <div class="mb-10"></div>
            
    </x-slot> 
    
</x-layout.guest>