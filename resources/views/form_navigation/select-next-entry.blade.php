@props(['person','first_name', 'last_name'])

<x-layout.guest>

    <x-slot name="title">
        Form Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Additional Details for {{ $first_name . ' ' . $last_name}}</h1>
            <div class="mt-4">
                @include('partials._success-message')
            </div>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        
        <div class="mt-4 grid grid-cols-7 gap-4">
            <div class="col-start-2 col-span-5 ... ">            
                <p class="text-lg text-center">This page enables you to add additional details related to <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span> into the database. {{ $person_id }}</p>
            </div>

            <div class="col-start-2 col-span-5 ... ">            
                <p class="mt-4 ">Click on the button below to add the address(es) where <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span> lived or lives and the years resident there:</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-4">
            <div class="col-start-2 col-span-1 ">
                <div class="">

                    <form method="GET" action="{{ route('addresses.createWithinPerson') }}">
                        @csrf  
                        
                        <input type="text" name="first_name" value="{{ $first_name }}" hidden>
                        <input type="text" name="last_name" value="{{ $last_name }}" hidden>

                        <button type="submit" class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                            <i class="fa-solid fa-address-book"></i> Add an Address for <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-7 gap-4">
            <div class="col-start-2 col-span-5 ... ">            
                <p class="mt-4 ">Click on the button below to add further details on the occupation(s) that <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span> had or has:</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-4">
            <div class="col-start-2 col-span-1 ">
                <div class="">

                    <form method="GET" action="{{ route('occupations.createWithinPerson', ['first_name' => $first_name, 'last_name' => $last_name]) }}"> 
                       
                        @csrf    
                        
                        <input type="text" name="first_name" value="{{ $first_name }}" hidden>
                        <input type="text" name="last_name" value="{{ $last_name }}" hidden>

                        <button type="submit" class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                            <i class="fa-solid fa-briefcase"></i> Add an Occupation for <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>
                        </button>
                    </form>
                
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-7 gap-4">
            <div class="col-start-2 col-span-5 ... ">            
                <p class="mt-4 ">Click on the button to upload a document(s) that relate to <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>:</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-4">
            <div class="col-start-2 col-span-1 ">
                <div class="">
                    
                    <form method="GET" action="{{ route('documents.createWithinPerson') }}">                        
                        @csrf    
                        <input type="text" name="person_id" value="{{ $person_id }}" hidden>
                        <input type="text" name="first_name" value="{{ $first_name }}" hidden>
                        <input type="text" name="last_name" value="{{ $last_name }}" hidden>

                        <button type="submit" class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                            <i class="fa fa-file-text" aria-hidden="true"></i> Add documents for <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>
                        </button>
                    </form>
                
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-7 gap-4">

            <div class="col-start-2 col-span-5 ... ">            
                <p class="mt-4 ">Click on the button to upload an image/images that relate to <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>:</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-4">

            <div class="col-start-2 col-span-1 ">
                <div class="">

                    <form method="GET" action="{{ route('images.createWithinPerson') }}">                       
                        @csrf    
                        <input type="text" name="person_id" value="{{ $person_id }}" hidden>
                        <input type="text" name="first_name" value="{{ $first_name }}" hidden>
                        <input type="text" name="last_name" value="{{ $last_name }}" hidden>

                        <button type="submit" class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                            <i class="fa fa-picture-o" aria-hidden="true"></i> Add images for <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>
                        </button>
                    </form>
                
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-7 gap-4">

            <div class="col-start-2 col-span-5 ... ">            
                <p class="mt-4 ">Click on the button below if you would like to link  <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span> with another person already on the database in a marriage, civil partnership or long-term relationship:</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-4">

            <div class="col-start-2 col-span-1 ">
                <div class="">

                    <form method="GET" action="{{ route ('marriage.show') }}">
                        @csrf    
                        
                        <input type="text" name="first_name" value="{{ $first_name }}" hidden>
                        <input type="text" name="last_name" value="{{ $last_name }}" hidden>

                        <button type="submit" class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                            <i class="fa fa-male" aria-hidden="true"></i> <i class="fa fa-female" aria-hidden="true"></i>  Enter a marriage/ other relationship for <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span>
                        </button>
                    </form>
                
                </div>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-7 gap-4">

            <div class="col-start-2 col-span-5 ... ">            
                <p class="">If the spouse or partner of <span class="font-bold">{{ $first_name . ' ' . $last_name }}</span> has not yet been entered into the database, go to the navigation bar at the top of the page and click <span class="font-bold">Enter > Enter a Person</span>. </p>
            </div>

            <div class="col-start-2 col-span-5 ... ">            
                <p class="mt-4 ">Click on the button below to go back to the Home Page</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-4">

            <div class="col-start-2 col-span-1 ">
                <div class="mb-8">

                    <a href="/home">          
                        <button class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 py-2 px-2 rounded-full border-2 border-black ">
                            <i class="fa-solid fa-house"></i> Back to Home Page
                        </button>
                    </a>
                
                </div>
            </div>
              
        </div>
    </x-slot>

</x-layout.guest>