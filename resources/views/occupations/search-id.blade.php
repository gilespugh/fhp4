<x-layout.guest>

    <x-slot name="title">
        Person to Find
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Find a Person's Details</h1>
        </div>   
    </x-slot>

    <x-slot name="subheading">
        <div class="text-center ">            
            <p class="px-3">Please enter below the First Name and Last Name of the Person whose Occupation you wish to add.</p>
        </div> 
    </x-slot>    
    
    <x-slot name="content">

        <form method="GET" action="{{ route('occupations.create') }}" name="find_person" enctype="multipart/form-data">
            @csrf

            <x-cards.search-id-card />
          
        </form> 
 
    </x-slot>

</x-layout.guest>