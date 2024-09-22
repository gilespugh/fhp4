<x-layout.guest>
    <x-slot name="title">
        Marriage_Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Marriage <span class="text-green-600">Update</span> or <span class="text-red-600">Delete</span></h1>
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
                                
                                <th>spouse A</th> 
                                <th>spouse B</th> 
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
                                <td>{{ App\Models\Person::find($marriage->spouse_A_id)->full_name }}</td>
                                <td>{{ App\Models\Person::find($marriage->spouse_B_id)->full_name }}</td>
                                <td>{{ $marriage->partner_type }}</td>
                                <td>{{ $marriage->marriage_date }}</td>
                                <td>{{ $marriage->marriage_location }}</td>
                                <td>{{ $marriage->divorce_date }}</td>
                                <td>{{ $marriage->sources }}</td>
                                <td>{{ $marriage->created_at }}</td>
                                <td>{{ $marriage->updated_at }}</td>
                                <td>
                                    
                                     <form method="GET" action="{{ route('marriage-admin.edit', ['marriage' => $marriage, 'spouse_A' => App\Models\Person::find($marriage->spouse_A_id) , 
                                     'spouse_B' => App\Models\Person::find($marriage->spouse_B_id) ]) }}">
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
