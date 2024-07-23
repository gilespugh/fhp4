<x-layout.guest>

    <x-slot name="title">
        People to Find
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Find a Couple's Details</h1>
        </div> 
        <div>
            <p class="font-bold italic text-center my-6">If the spouse/partner has not yet been entered into the database you should do this step first, by clicking here <a href="/people/create"> <span class="text-blue-500">Enter a Person</span></a>.</p>
        </div> 
    </x-slot>
    
    <x-slot name="content">
           
        <form method="GET" action="{{ route('marriage_people.create') }}" name="find_two_people" enctype="multipart/form-data">
            @csrf
            
            <x-cards.search-ids-card />

        </form> 
 
    </x-slot>

</x-layout.guest>