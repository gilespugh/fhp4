<x-layout.guest>

    <x-slot name="title">  
        Image Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Enter an Image</h1>
        </div>   
    </x-slot>

    <x-slot name="content">
        
            <div class=" mt-0 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-10 ... ">            
                    <p class="italic text-center mt-6 px-4">Please enter an image for <span class="font-bold">{{ $full_name }}</span>.</p>
                </div>
            </div>

            <form action="{{ route('images.store') }}" method="post" enctype="multipart/form-data"> 
                @csrf
            
                <input type="text" name="person_id" id="person_id" value="{{ $person_id }}" hidden> 

                <x-cards.image-card />

            </form>

            <div class="mb-10"></div>

                    
    </x-slot> 

    {{-- <x-slot name="script">
        @vite(['resources/js/additional_occupation.js'])
    </x-slot> --}}
    
</x-layout.guest>