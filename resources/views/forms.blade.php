<x-layout.guest>

    <x-slot name="title">
        Home Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1>Welcome to the Forms Page</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div ms-4>
            <p>This page is for selecting the appropriate form for data entry.</p>
            <a href="/form/enter-person"> Person Entry Form</a>
        </div>
    </x-slot>

    
</x-layout.guest>