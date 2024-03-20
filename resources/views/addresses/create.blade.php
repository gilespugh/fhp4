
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

      @unless(count($people) == 0)

      @foreach($people as $person)
        <x-cards.address-card :person="$person" />
      @endforeach

      @else
      <p>No people found</p>
      @endunless
            
    </x-slot> 

    <x-slot name="script">
        @vite(['resources/js/additional_address.js'])
    </x-slot>
    

</x-layout.guest>