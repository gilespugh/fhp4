@props(['first_name', 'last_name'])

<x-layout.guest>

    <x-slot name="title">
        Person to Find
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Find a Couple's Details</h1>
        </div> 
        
    </x-slot>
    
    <x-slot name="content">
        <div class="grid grid-cols-12 gap-4">
            <div class="col-start-4 col-span-6 ">
            <p class="font-bold italic text-center my-6">If the spouse/partner has not yet been entered into the database you should do this step first, by clicking here <a href="/people/create"> <span class="text-blue-500">Enter a Person</span></a>.</p>
            </div>
        </div>    
        <form method="GET" action="{{ route('marriage_people.create') }}" name="find_two_people" enctype="multipart/form-data">
            @csrf
            <div class="grid grid-cols-12 gap-4">
                <div class="col-start-4 col-span-6 ">
                    <p class="text-center">You would like to record a relationship with:</p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-5 col-span-2 ">
                    <input type="text" name="first_name_1" class="w-40 h-7 ml-16 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name 1" value="{{ $first_name }}" required>
                    {{-- {{old('first_name_1')}} --}}

                    @error('first_name_1')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-2 ">
                    <input type="text" name="last_name_1" class="w-48 h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name 1" value="{{ $last_name }}" required>
                    {{-- {{old('last_name_1')}} --}}

                    @error('last_name_1')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-12 gap-4">
                <div class="col-start-4 col-span-6 ">
                    <p class="text-center mt-6">and a second person whose First Name and Last Name you should enter below: </p>
                </div>
            </div>
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-5 col-span-2 ">
                    <input type="text" name="first_name_2" class="w-40 h-7 ml-16 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name 2" value="{{old('first_name_2')}}" required>

                    @error('first_name_2')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-2 ">
                    <input type="text" name="last_name_2" class="w-48 h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name 2" value="{{old('last_name_2')}}" required>

                    @error('last_name_2')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
                        
            <div class="mt-6 flex justify-center">
                <button type="submit" class="w-52 h-16 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Find People</button>
            </div>
        </form> 
 
    </x-slot>

</x-layout.guest>