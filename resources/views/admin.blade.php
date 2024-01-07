<x-layout.guest>
    <x-slot name="title">  
        Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Admin Page</h1>
        </div>   
    </x-slot>

    <x-slot name="content">    
        <div class="standard">
            <h2>You have arrived at the admin page</h2>
        </div>    
    </x-slot>
    
</x-layout.app>