<x-layout.guest>
    <x-slot name="title">
        Admin Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Change the Database</h1>
        </div>
    </x-slot>

    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-4 col-span-3">

                <p class="text-center -ml-4">This page is for amending the database by changing a person's details, their address, their occupation or a relevant source. To add to the database click here: <a href="/forms" class="inline font-medium text-blue-600 dark:text-blue-500 hover:underline">Additions.</a></p>

                {{-- <p> To delete from the database click here: <a href="/delete" class="inline font-medium text-blue-600 dark:text-blue-500 hover:underline"> Deletion</a></p> --}}
            </div>

            <div class="col-start-4 col-span-3 text-center mt-5">
                <h2 class="text-base sm:text-lg  md:text-xl lg:text-2xl font-bold">Update</h2>
            </div>

            <div class="col-start-5 col-span-2 ">

                <div class="mt-4 -ml-4">
                    <a href="/form/update-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update a Person</button></a>
                </div>

                <div class="mt-4 -ml-4">
                    <a href="/form/enter-spouse"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update an Address</button></a>
                </div>

                <div class="mt-4 -ml-4">
                    <a href="/form/enter-child"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update an Occupation</button></a>
                </div>

                <div class="mt-4 -ml-4">
                    <a href="/form/standard-search"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update a Source</button></a>
                </div>
            </div>

            <div class="col-start-4 col-span-3 text-center mt-5">
                <h2 class="text-base sm:text-lg  md:text-xl lg:text-2xl font-bold">Delete</h2>
            </div>

            <div class="col-start-5 col-span-2 ">
                <div class="mt-4 -ml-4">
                    <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete a Person</button></a>
                </div>
                <div class="mt-4 -ml-4">
                    <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete an Address</button></a>
                </div>
                <div class="mt-4 -ml-4">
                    <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete an Occupation</button></a>
                </div>
                <div class="mt-4 -ml-4">
                    <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Delete a Source</button></a>
                </div>
            </div>
        </div>
    </x-slot>

</x-layout.guest>
