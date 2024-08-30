<x-layout.guest>
    <x-slot name="title">
        Admin Dashboard
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Admin Panel</h1>
        </div>

        <div class="mt-4 text-center">
            @include('partials._success-message')
            @include('partials._error-message')
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-4 col-span-3">

                <p class="text-center">This page is for amending the database by changing a person's details, their address, or their occupation.  To change a source go to Update a Person. 
              
            </div>

            <div class="col-start-4 col-span-3 text-center mt-5">
                <h2 class="text-base sm:text-lg  md:text-xl lg:text-2xl font-bold">Create</h2>
            </div>

            <div class="col-start-4 col-span-3 mx-auto">

                <div class=" ">
                    <a href="/forms"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">New Entry</button></a>
                </div>

            </div>
            <div class="col-start-4 col-span-3 text-center mt-5">
                <h2 class="text-base sm:text-lg  md:text-xl lg:text-2xl font-bold"><span class="text-green-700">Update</span> or <span class="text-red-600">Delete</span></h2>
            </div>

            <div class="col-start-4 col-span-3 mx-auto place-items-center">

                <div class="mt-4 ">
                    <a href="{{ route('person-admin-list.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update a Person</button></a>
                </div>

                <div class="mt-4 ">
                    <a href="{{ route('address-admin-list.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update an Address</button></a>
                </div>

                <div class="mt-4 ">
                    <a href="/admin/occupation-admin/occupation-admin-list"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update an Occupation</button></a>
                </div>
                
            </div>

            <div class="col-start-3 col-span-5  ">
                <div class="text-center">
                    <a href="{{ route('marriage-admin-list.index') }}"> <button class="w-80 h-20 rounded-full px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update a Marriage/ Civil Partnership/ Long Term Relationship</button></a>                    
                </div>
            </div>
            <div class="col-start-4 col-span-3 mx-auto">                
                <div class=" ">
                    <a href="{{ route('document-admin.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update a Document</button></a>
                </div>
                <div class="mt-4 ">
                    <a href="{{ route('image-admin.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update an Image</button></a>
                </div>                         
            </div>

            <div class="col-start-4 col-span-3 text-center mt-5">
                <h2 class="text-base sm:text-lg  md:text-xl lg:text-2xl font-bold">Delete</h2>
            </div>

            <div class="col-start-4 col-span-3 mx-auto">
                <div class="mt-4 ">
                    <a href="/admin/person-admin/person-admin-list"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete a Person</button></a>
                </div>
                <div class="mt-4 ">
                    <a href="{{ route('address-admin-list.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete an Address</button></a>
                </div>
                <div class="mt-4 ">
                    <a href="{{ route('occupation-admin-list.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete an Occupation</button></a>
                </div>                
            </div>
            <div class="col-start-3 col-span-5  ">
                <div class="text-center">
                    <a href="{{ route('marriage-admin-list.index') }}"> <button class="w-80 h-20 rounded-full px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete a Marriage/ Civil Partnership/ Long Term Relationship</button></a>                    
                </div>
            </div>
            <div class="col-start-4 col-span-3 mx-auto">                
                <div class=" ">
                    <a href="{{ route('document-admin.index') }}"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete a Document</button></a>
                </div>
                <div class="mt-4 ">
                    <a href="{{ route('image-admin.index') }}t"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete an Image</button></a>
                </div>                         
            </div>
        </div>
    </x-slot>

</x-layout.guest>
