<x-layout.guest>

    <x-slot name="title">
        Person to Edit
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Select the Person To Update</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        
        <div class="text-center ">            
            <p class="px-3">Please enter below the First Name and Last Name of the Person you want to update.</p>
        </div>
      
        {{-- {{ route('search.index') }} --}}
    
        <form method="GET" action="\people\show" name="find_person" enctype="multipart/form-data">
            @csrf
            <div class="mt-4 grid grid-cols-12 gap-4">
                <div class="col-start-5 col-span-2 ">
                    <input type="text" name="first_name" class="w-48 h-7 ml-16 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="First name *" aria-label="First name" value="{{old('first_name')}}" required>

                    @error('first_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
                <div class="col-start-7 col-span-2 ">
                    <input type="text" name="last_name" class="w-48 h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Last name *" aria-label="Last name" value="{{old('last_name')}}" required>

                    @error('last_name')
                        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
                    @enderror
                </div>
            </div>
                        
            <div class="mt-6 flex justify-center">
                <button type="submit" class="w-52 h-16 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Find Update Form</button>
            </div>
        </form> 
 
    </x-slot>

</x-layout.guest>