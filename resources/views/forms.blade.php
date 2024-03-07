<x-layout.guest>

    <x-slot name="title">
        Home Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Forms to Enter and Access Information</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-4 col-span-3 ... ">
            
                <p class="text-center -ml-4">This page is for selecting the appropriate form for data entry.</p>
            </div>
            
            <div class="col-start-5 col-span-2 ">

                <div class="mt-4 -ml-4">
                   <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Person Entry Form</button></a>
                </div>

                <div class="mt-4 -ml-4">
                    <a href="/form/enter-spouse"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Spouse Entry Form</button></a>
                 </div>

                 <div class="mt-4 -ml-4">
                    <a href="/form/enter-child"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Child Entry Form</button></a>
                 </div>

                 <div class="mt-4 -ml-4">
                    <a href="/addresses/create-address"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Addresses</button></a>
                 </div>

                 <div class="mt-4 -ml-4">
                    <a href="/occupations/create-occupation"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Occupations</button></a>
                 </div>

                 <div class="mt-4 -ml-4">
                    <a href="/form/update-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Update a Person Form</button></a>
                 </div>

            </div>
        </div>
    </x-slot>

    
</x-layout.guest>