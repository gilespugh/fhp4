<x-layout.guest>

    <x-slot name="title">
        Home Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Welcome to the Home Page!</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-6 gap-4">
            <div class="col-start-2 col-span-4 ...">
                <p>This is the landing page for the site.</p>
            </div>
        </div>
    </x-slot>

    
</x-layout.guest>