<x-layout.guest>

    <x-slot name="title">
        Form Nav - Spouse1
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Form for Entering a new Person to the Database</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-2 col-span-7 ... ">            
                <p class="">Thank you for entering the family member's details. We next need to know if they had any spouses or partners.</p>
                <p class="mt-6"> When you have submitted the details of the first spouse or partner, we will ask you if you would also like to add some brief details of any children they may have had.</p>
                <p class="mt-6"> To proceed please click on the button below:</p>
            </div>

            <div class="col-start-3 col-span-4 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Spouse/Partner Entry Form</button></a>
                </div>
            </div>
        </div>
    </x-slot>

</x-layout.guest>