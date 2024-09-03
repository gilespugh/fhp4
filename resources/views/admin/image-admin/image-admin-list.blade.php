<x-layout.guest>
    <x-slot name="title">
        Person_Admin
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Image <span class="text-green-600">Update</span> or <span class="text-red-600">Delete</span></h1>
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-4 col-span-3">

                <p class="text-center">Select the entry you would like to change or delete. </p>
              
            </div>

            <div class="col-start-3 col-span-3 mx-auto">

                <div class=" ">
                    <table class="border-separate border-spacing-2 border border-slate-400">
                        <thead>
                            <tr>
                                <th>Uploaded_file_path</th>
                                <th>Sources</th>
                                <th>Update</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($images as $image)
                            <tr>
                                <td>{{ $image->uploaded_image_path }}</td>
                                <td>{{ $image->sources }}</td>
                                <td>
                                    <form method="GET" action="{{ route('image-admin.edit', ['image' => $image]) }}">
                                        @csrf                                    
                                        <button  class="btn_update">Update</button>
                                    </form>
                                
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('image-admin.destroy', ['image' => $image]) }}">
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
