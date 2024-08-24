<x-layout.guest>
    <x-slot name="title">
        Marriage_Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Marriage Update or Delete</h1>
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-5 col-span-4">

                <p class="text-center italic">This page is for selecting a marriage/civil partnership or long term relationship for amending or deleting in the database. 
              
            </div>
            {{-- {{ dd($marriages); }} --}}

            <div class="col-start-1 col-span-12 mx-auto">

                <div class=" ">
                    <table class="border-separate border-spacing-2 border border-slate-400">
                        <thead>
                            <tr>
                                
                                <th>person</th> 
                                <th>spouse</th> 
                                <th>partner_type</th> 
                                <th>marriage_date</th>
                                <th>marriage_location</th>
                                <th>divorce_date</th>
                                <th>sources</th>
                                <th>created_at</th>
                                <th>update_at</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($marriages as $marriage)
                            <tr>
                                {{-- Adjust --}}
                                @foreach($marriage->people as $person)
                                    <td>{{ $person->full_name }}</td>
                                @endforeach
                                <td>{{ $marriage->partner_type }}</td>
                                <td>{{ $marriage->marriage_date }}</td>
                                <td>{{ $marriage->marriage_location }}</td>
                                <td>{{ $marriage->divorce_date }}</td>
                                <td>{{ $marriage->sources }}</td>
                                <td>{{ $marriage->created_at }}</td>
                                <td>{{ $marriage->updated_at }}</td>
                                <td><span style="display:none;">
                                    @foreach($marriage->people as $person)
                                        @if($loop->iteration == 1)
                                            {{$person1 = $person->id}}
                                        @elseif ($loop->iteration == 2) 
                                            {{$spouse = $person->id}}
                                        @else
                                            No spouse details
                                        @endif
                                    @endforeach
                                    </span>
                                     <form method="GET" action="{{ route('marriage-admin.edit', ['marriage' => $marriage, 'person' => $person1, 'spouse' => $spouse]) }}">
                                        @csrf                                    
                                        <button  class="btn_update">Update</button>
                                    </form>                              
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('marriage-admin.destroy', ['marriage' => $marriage]) }}">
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
