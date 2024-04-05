<x-layout.guest>
    <x-slot name="title">
        Show Address
    </x-slot>
  
    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Show Addresses </h1>
            <div class="mt-4">
                @include('partials._success-message')
            </div>
        </div>
    </x-slot>
  
    <x-slot name="content">
        @foreach($person as $p)
            {{-- {{ $full_name = $p->full_name; }} --}}
            {{-- {{ $extracted_person = $p; }} --}}
        @endforeach
        @unless(count($addresses) == 0)
        @foreach($addresses as $address)
        
            <div class="bg-green_light_camo flex flex-row mt-8 mb-4"> 
       
                <h3 class=" text-yellow-400 text-base sm:text-lg  md:text-xl lg:text-2xl font-bold p-2">Address  Entries for: {{ $p->full_name }}</h3>
                                    
                    <form method="GET" action="{{ route('addresses.edit', ['address' => $address, 'person' => $p]) }}">
                        @csrf     
                        <button class="bg-beige_cream hover:bg-green-400 text-red-600 text-xl font-bold py-2 my-2 mx-6 px-4 rounded-full border border-black ">
                            <i class="fa-solid fa-pencil mx-3 pt-2 "></i> Edit
                        </button>
                    </form>
            
                    <form method="POST" action="{{ route('addresses.destroy', ['address' => $address]) }}">
                        @csrf
                        @method('delete')
                        <button class="bg-beige_cream hover:bg-green-400 text-red-600 text-xl font-bold py-2 my-2 mx-6 px-4 rounded-full border border-black ">
                            <i class="fa-solid fa-trash mx-3 pt-2 "></i> Delete
                        </button>
                    </form>
            </div>

            <table class="table-auto text-center">
                <tr class="border border-solid border-l-0 border-r-0 border-black text-xl font-bold  ">
                    <th class="px-20">Start Date</th>  
                    <th class="px-20">End Date</th>
                    <th class="px-20">Building Name</th>
                    <th class="px-20">Road or Street Number and Name</th>
                    <th class="px-20">Village or Area of Town</th> 
                    <th class="px-20">Town or City</th>
                    <th class="px-20">County or State</th>
                    <th class="px-20">Postcode or ZIP</th>
                    <th class="px-20">Country</th>  
                    <th class="px-20">Telephone - Landline</th>
                    <th class="px-20">Telephone - Mobile</th>
                    <th class="px-20">Other address details</th>         
                </tr>
                <tr class="text-xl">                    
                    <td>{{ $address->start_date }}</td>
                    <td>{{ $address->end_date }}</td>
                    <td>{{ $address->number_road_name }}</td>
                    <td>{{ $address->village_area_of_town }}</td>
                    <td>{{ $address->town_city }}</td> 
                    <td>{{ $address->county_state }}</td>
                    <td>{{ $address->postal_code }}</td>
                    <td>{{ $address->country }}</td>
                    <td>{{ $address->email }}</td> 
                    <td>{{ $address->landline_telephone }}</td>
                    <td>{{ $address->mobile_telephone }}</td>
                    <td>{{ $address->other_address_details }}</td> 
                </tr>
            </table>           

        @endforeach
        @else
        <p>No addresses found</p>
        @endunless

    </x-slot>
  
  </x-layout.guest>