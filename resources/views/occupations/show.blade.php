<x-layout.guest>
    <x-slot name="title">
        Show 
    </x-slot>
  
    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Show Occupations </h1>
            <div class="mt-4">
                @include('partials._success-message')
            </div>
        </div>
    </x-slot>
  
    <x-slot name="content">
        @unless(count($occupations) == 0)
        @foreach($occupations as $occupation)
        
            <div class="bg-green_light_camo flex flex-row mt-8 mb-4"> 
        
                <h3 class=" text-yellow-400 text-base sm:text-lg  md:text-xl lg:text-2xl font-bold p-2">Occupation  Entries for: {{ $person->full_name }}</h3>

                    <form method="GET" action="{{ route('occupations.edit', ['occupation' => $occupation, 'person' => $person]) }}">
                        @csrf     
                        <button class="bg-beige_cream hover:bg-green-400 text-red-600 text-xl font-bold py-2 my-2 mx-6 px-4 rounded-full border border-black ">
                            <i class="fa-solid fa-pencil mx-3 pt-2 "></i> Edit
                        </button>
                    </form>
            
                    <form method="POST" action="{{ route('occupations.destroy', ['occupation' => $occupation]) }}">
                        @csrf
                        @method('delete')
                        <button class="bg-beige_cream hover:bg-green-400 text-red-600 text-xl font-bold py-2 my-2 mx-6 px-4 rounded-full border border-black ">
                            <i class="fa-solid fa-trash mx-3 pt-2 "></i> Delete
                        </button>
                    </form>
            </div>
           
            <table class="table-auto text-center">
                <tr class="border border-solid border-l-0 border-r-0 border-black text-xl font-bold  ">
                    <th class="px-20">Role</th>  
                    <th class="px-20">Organisation</th>
                    <th class="px-20">Comments</th>
                    <th class="px-20">Start Date</th>
                    <th class="px-20">End Date</th>            
                </tr>
                <tr class="text-xl">
                    <td>{{ $occupation->role }}</td>
                    <td>{{ $occupation->organisation }}</td>
                    <td>{{ $occupation->comments }}</td>
                    <td>{{ $occupation->start_date }}</td>
                    <td>{{ $occupation->end_date }}</td>            
                </tr>
            </table>           

        @endforeach
        @else
        <p>No occupations found</p>
        @endunless

    </x-slot>
  
  </x-layout.guest>