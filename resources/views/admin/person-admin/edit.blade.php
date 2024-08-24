<x-layout.guest>
    <x-slot name="title">
        Show All
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Edit a Person</h1>
            <p>The person to edit is: {{ $person->full_name }}</p>
        </div>

        <div class="mt-4 text-center text-xl">
            @include('partials._success-message')
        </div>

    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">
                <p class="italic text-center mt-6 px-4">This page is to edit the entry of a family member. </p>
                <p class="italic text-center px-4"></p>
            </div>
        </div>

        <form method="POST" action="{{ route('person-admin.update', [$person->id]) }}" name="person" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <x-cards.people-edit-card :person="$person" />
    
        </form>
    
        <div class="mb-10"></div>
    </x-slot>

</x-layout.guest>