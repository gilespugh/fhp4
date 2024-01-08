<x-layout.guest>

    <x-slot name="title">
        spouse(s)/partners
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Selecting to Add a Spouse</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="px-3">Thank you for entering [Name of Last Insert ID] into the system.  If they have a spouse or partner, you may now like to add some brief details.</p>
                <p class="mt-4 px-3"> To add a spouse or partner please click on the button below:</p>
            </div>

            <div class="col-start-4 col-span-6 ">
                
                <div class="mt-4 mx-32">
                    <a href="/form/enter-spouse"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Spouse Entry Form</button></a>
                 </div>

                 <p>Otherwise click on "Family History" in the top right hand corner to get back to the Home page.</p>
            </div>
        </div>
    </x-slot>

</x-layout.guest>