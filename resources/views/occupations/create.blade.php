<x-layout.guest>

    <x-slot name="title">  
        Occupation Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Enter One or More Occupations</h1>
        </div>   
    </x-slot>

    <x-slot name="content">
        @unless(count($people) == 0)


        @foreach($people as $person)

            <div class=" mt-0 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-10 ... ">            
                    <p class="italic text-center mt-6 px-4">Please enter one or more occupation for <span class="font-bold">{{ $person->full_name }}</span>.</p>
                </div>
            </div>

            <form action="{{ route('occupations.store') }}" method="post" enctype="multipart/form-data"> 
                @csrf
            
                <input type="text" name="source" id="source" value="21" hidden>
            
                <input type="text" name="person_id" id="person_id" value="{{ $person->id }}" hidden>

                <x-cards.occupation-card />

            </form>

            <div class="mb-10"></div>


        @endforeach
  
        @else
        <p>No people found</p>
        @endunless
                    
    </x-slot> 

    <x-slot name="script">
        @vite(['resources/js/additional_occupation.js'])
    </x-slot>
    
</x-layout.guest>