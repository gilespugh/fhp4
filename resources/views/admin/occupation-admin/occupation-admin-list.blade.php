@props([
    'occupation',
])

<x-layout.guest>
    <x-slot name="title">
        Occupation_Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Occupation Update or Delete</h1>
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-5 col-span-4">

                <p class="text-center">This page is for amending the database by changing or deleting a person's occupation. 
              
            </div>

            <div class="col-start-4 col-span-6 mx-auto">

                <div class=" ">
                    <table class="border-separate border-spacing-2 border border-slate-400">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Role</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            @foreach($occupationsWithPeople as $occupationWithPerson)
                            {{-- {{ dd($occupationWithPerson); }} --}}
                            <tr>
                                
                                <td>{{ $occupationWithPerson->people->full_name }}</td>
                                
                                <td>{{ $occupationWithPerson->role }}</td>
                                <td>{{ $occupationWithPerson->start_date }}</td>
                                <td>{{ $occupationWithPerson->end_date }}</td>
                                
                                <td>
                                    
                                    <form method="GET" action="{{ route('occupation-admin.edit', ['occupationWithPerson' => $occupationWithPerson]) }}">
                                        @csrf                                    
                                        <button  class="btn_update">Update</button>
                                    </form>
                                
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('occupation-admin.destroy', ['occupationWithPerson' => $occupationWithPerson]) }}">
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
                {{-- {{ dump($occupationWithPerson->people) }}
                {{ dd($occupationWithPerson); }} --}}

            
    </x-slot>

</x-layout.guest>
