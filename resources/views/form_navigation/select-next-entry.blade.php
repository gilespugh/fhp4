<x-layout.guest>

    <x-slot name="title">
        Form Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Adding Additional Details to the Database</h1>
            <div class="mt-4">
                @include('partials._success-message')
            </div>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-3 gap-4">
            <div class="col-start-2 col-span-1 ... ">            
                <p class="">You have been redirected to add additional details related to <span class="font-bold">{{ $full_name }}</span> into the database.</p>
                <p class="mt-6"> This is the id of the first person entered: {{ $firstPersonId }}</p>
                <p class="mt-6"> To proceed please click on the most appropriate button below.</p>
            </div>

            <div class="col-start-2 col-span-1 ... ">            
                <p class="mt-4">This allows you to add <span class="font-bold">{{ $full_name }}</span>'s spouse or partner, and marriage details.  Once submitted you will revert back here to add subsequent spouses or partners or move on to adding children.</p>
            </div>

            <div class="col-start-2 col-span-1 ">

                    <form method="GET" action="{{ route('spouses.create', ['firstPersonId' => $firstPersonId, 'full_name' => $full_name]) }}">
                        @csrf            
                        <button class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black">
                            <i class="fa-solid fa-user mx-3 pt-2" aria-hidden="true"></i> Add a Spouse / Partner for <span class="font-bold">{{ $full_name }}</span>
                        </button>                       
                    </form>

            </div>
            
                <div class="col-start-2 col-span-1 ... ">            
                    <p class="mt-4">This allows you to add <span class="font-bold">{{ $full_name }}</span>'s child.  Once submitted you will revert back here to add other children.</p>
                </div>

                <div class="col-start-2 col-span-1 ">
                    <div class="">

                        <form method="GET" action="{{ route('children.create', ['firstPersonId' => $firstPersonId, 'full_name' => $full_name]) }}">
                            @csrf            
                            <button class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                                <i class="fa-solid fa-child"></i> Add a Child for <span class="font-bold">{{ $full_name }}</span>
                            </button>
                        </form>

                    </div>                
                </div>

                <div class="col-start-2 col-span-1 ... ">            
                    <p class="mt-4">This allows you to add the address(es) where <span class="font-bold">{{ $full_name }}</span> lived or lives and the years resident there.</p>
                </div>

                <div class="col-start-2 col-span-1 ">
                    <div class="">

                        <form method="GET" action="{{ route('addresses.create', ['firstPersonId' => $firstPersonId, 'full_name' => $full_name]) }}">
                            @csrf            
                            <button class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                                <i class="fa-solid fa-address-book"></i> Add an Address for <span class="font-bold">{{ $full_name }}</span>
                            </button>
                        </form>

                    </div>
                </div>

                <div class="col-start-2 col-span-1 ... ">            
                    <p class="mt-4">This allows you to add further details on the occupation(s) that <span class="font-bold">{{ $full_name }}</span> had or has, including the role, the organisation and the years.</p>
                </div>

                <div class="col-start-2 col-span-1 ">
                    <div class="">

                        <form method="GET" action="{{ route('occupations.create', ['firstPersonId' => $firstPersonId, 'full_name' => $full_name]) }}">
                            @csrf            
                            <button class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 mb-4 py-2 px-2 rounded-full border-2 border-black ">
                                <i class="fa-solid fa-briefcase"></i> Add further Occupations for <span class="font-bold">{{ $full_name }}</span>
                            </button>
                        </form>
                    
                    </div>
                </div>

                <div class="col-start-2 col-span-1 ... ">            
                    <p class="mt-4">Click on the button below to go back to the Home Page.</p>
                </div>

                <div class="col-start-2 col-span-1 ">
                    <div class="mb-8">

                        <a href="/">          
                            <button class="bg-green-400 hover:text-red-500 text-black text-base font-sans font-medium w-3/4 justify-items-center ms-14 py-2 px-2 rounded-full border-2 border-black ">
                                <i class="fa-solid fa-house"></i> Back to Home Page
                            </button>
                        </a>
                    
                    </div>
                </div>
              
        </div>
    </x-slot>

</x-layout.guest>