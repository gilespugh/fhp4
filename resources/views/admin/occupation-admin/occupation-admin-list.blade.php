@props([
    'occupations',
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

            <div class="col-start-3 col-span-6 mx-auto">

                <div class=" ">
                    <table class="border-separate border-spacing-2 border border-slate-400">
                        <thead>
                            <tr>
                                <th>Full Name</th>
                                <th>Role</th>
                                <th>Organisation</th>
                                <th>Comments</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Sources</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            @foreach($occupations as $occupation)
                            {{-- {{ dd($occupation); }} --}}
                            <tr>
                                
                                <td>
                                    {{ \App\Models\Person::find($occupation->person_id)->full_name}}
                                    
                                                                       
                                </td>                                                                
                                <td>{{ $occupation->role }}</td>
                                <td>{{ $occupation->organisation }}</td>
                                <td>{{ $occupation->comments }}</td>
                                <td>{{ $occupation->start_date }}</td>
                                <td>{{ $occupation->end_date }}</td>
                                <td>{{ $occupation->sources }}</td>
                                
                                <td>
                                    
                                    <form method="GET" action="{{ route('occupation-admin.edit', ['occupation' => $occupation]) }}">
                                        @csrf                                    
                                        <button  class="btn_update">Update</button>
                                    </form>
                                
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('occupation-admin.destroy', ['occupation' => $occupation]) }}">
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
                {{-- {{ dump($occupation->people) }}
                {{ dd($occupation); }} --}}

            
    </x-slot>

</x-layout.guest>
