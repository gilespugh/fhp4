<x-layout.guest>

    <x-slot name="title">  
        Parent-Child Link
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Link Children to Parents</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

            <div class=" mt-0 grid grid-cols-12 gap-4 ">
                <div class="col-start-2 col-span-10 ">            
                    <p class="italic text-justify mt-6 px-4">Clicking on the button below runs a program to create a relationship between recently-entered people who have a parent or child relationship with someone already in the database.</p>
                    <p class="italic text-justify mt-2 px-4">When a person is entered in the database, users are requested to provide the first and last names of their father and mother. This program seeks people with those names, to establish a link between the child and the parent. </p> 
                    <p class="italic text-justify mt-2 px-4">To help reduce the chance of creating a relationship with someone unrelated but with the same name, there is an additional search criterion. The named father or mother must also be between the ages of 15 and 75 at the birth date of the child. </p>
                    <p class="italic text-justify mt-2 px-4">This process of linking the generations also happens automatically each time someone logs into the program.</p>
                    <p class="italic text-justify mt-2 px-4">Any relationships not (or erroneously) established by this process, can be corrected by the site's webmaster.  Please email them with the details.</p>
                    
                </div>
            </div>

            <div class=" mt-0 grid grid-cols-12 gap-4">
                <div class="col-start-6 col-span-3 mt-10"> 
                <form method="GET" action="{{ route('people.parent_update') }}">
                    @csrf                                    
                    <button type="submit" class= "text-yellow-500 bg-green-700 hover:bg-green-800 focus:outline-none focus:ring-4 focus:ring-green-300 font-medium rounded-full border-2 border-black text-xl px-5 py-2.5 text-center me-2 mb-2   hover:text-yellow-50">Parent Update</button>
                </form> 
            </div>
            
            <div class="mb-10"></div>
                    
    </x-slot> 

    <x-slot name="script">
        @vite(['resources/js/additional_occupation.js'])
    </x-slot>
    
</x-layout.guest>