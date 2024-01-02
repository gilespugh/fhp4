<x-layout.guest>

    <x-slot name="title">
        Contact Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1>Contact Page</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <p>This is the contact page for the site.</p>
    </x-slot>
    
</x-layout.guest>