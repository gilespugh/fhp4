<x-layout.guest>
    <x-slot name="title">
        Edit Address
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Edit an Address Database Entry</h1>
            <p >The person/people associated with this address is/are:
                @foreach($address->people as $person)
                    <span class="font-bold italic">{{ $person->full_name }}</span>
                @endforeach
            </p>
        </div>

        <div class="mt-4 text-center text-xl">
            @include('partials._success-message')
        </div>

    </x-slot>

    <x-slot name="content">

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">
                <p class="italic text-center mt-6 px-4">This page is to edit the address associated with a family member. </p>
                <p class="italic text-center px-4"></p>
            </div>
        </div>

        <form method="POST" action="{{ route('address-admin.update', $address) }}" name="address" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <x-cards.address-edit-card :address="$address" />

            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="text-base italic text-right pe-8">Enter this revised address into the database by clicking Submit: </p>
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="submit" name="" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
                </div>
            </div>
    
        </form>
    
        <div class="mb-10"></div>
    </x-slot>

</x-layout.guest>