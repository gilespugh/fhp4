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
          <x-cards.occupation-card :person="$person" />
        @endforeach
  
        @else
        <p>No people found</p>
        @endunless
                    
    </x-slot> 

    <x-slot name="script">
        @vite(['resources/js/additional_occupation.js'])
    </x-slot>
    
</x-layout.guest>