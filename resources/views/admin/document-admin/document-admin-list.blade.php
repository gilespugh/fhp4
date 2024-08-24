<x-layout.guest>
    <x-slot name="title">
        Person_Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Person Update or Delete</h1>
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-4 col-span-3">

                <p class="text-center">This page is for amending the database by changing or deleting a person's details. 
              
            </div>

            <div class="col-start-4 col-span-3 mx-auto">

                <div class=" ">
                    <table class="border-separate border-spacing-2 border border-slate-400">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($people as $person)
                            <tr>
                                <td>{{ $person->full_name }}</td>
                                <td>
                                    <form method="GET" action="{{ route('person-admin.edit', ['person' => $person]) }}">
                                        @csrf                                    
                                        <button  class="btn_update">Update</button>
                                    </form>
                                
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('person-admin.destroy', $person->id) }}">
                                        @csrf 
                                        @method('delete') 
                                        {{-- Form Method Spoofing required --}}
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
