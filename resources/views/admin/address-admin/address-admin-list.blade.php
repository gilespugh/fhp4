<x-layout.guest>
    <x-slot name="title">
        Address_Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Address <span class="text-green-600">Update</span> or <span class="text-red-600">Delete</span></h1>
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-5 col-span-4">

                <p class="text-center">Select the entry you would like to change or delete. </p>
              
            </div>

            <div class="col-start-1 col-span-12 mx-auto">

                <div class=" ">
                    <table class="border-separate border-spacing-2 border border-slate-400">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>building_name</th> 
                                <th>number_road_name</th> 
                                <th>village_area_of_town</th> 
                                <th>town_city</th>
                                <th>county_state</th>
                                <th>postal_code</th>
                                <th>country</th>

                                <th>email</th>
                                
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($addressesWithPeople as $addressWithPerson)
                            <tr>
                                @foreach($addressWithPerson->people as $person)
                                    <td>{{ $person->full_name }}</td>
                                @endforeach
                                <td>{{ $addressWithPerson->building_name }}</td>
                                <td>{{ $addressWithPerson->number_road_name }}</td>
                                <td>{{ $addressWithPerson->village_area_of_town }}</td>
                                <td>{{ $addressWithPerson->town_city }}</td>
                                <td>{{ $addressWithPerson->county_state }}</td>
                                <td>{{ $addressWithPerson->postal_code }}</td>
                                <td>{{ $addressWithPerson->country }}</td>
                                
                                <td>{{ $addressWithPerson->email }}</td>
                                
                                <td>
                                     <form method="GET" action="{{ route('address-admin.edit', ['address' => $addressWithPerson]) }}">
                                        @csrf                                    
                                        <button  class="btn_update">Update</button>
                                    </form>                              
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('address-admin.destroy', ['address' => $addressWithPerson]) }}">
                                        @csrf 
                                        @method('delete') 
                                        <button class="btn_delete">Delete</button>
                                    </form>
                                </td> 
                            </tr>
                            @endforeach                            
                        </tbody>
                    </table>
                </div>


            
    </x-slot>

</x-layout.guest>
