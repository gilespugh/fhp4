<x-layout.guest>

    <x-slot name="title">
        Form Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Adding Additional Details to the Database</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-3 col-span-6 ... ">            
                <p class="">Your have been redirected to add additional details on a family member into the database.</p>
                <p class="mt-6"> </p>
                <p class="mt-6"> To proceed please click on the most appropriate button below:</p>
            </div>

            <div class="col-start-3 col-span-6 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="min-w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Add an Address for [Person Entered]</button></a>
                </div>
            </div>
            <div class="col-start-3 col-span-6  ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Add an Occupation for [Person Entered]</button></a>
                </div>
            </div>
            <div class="col-start-3 col-span-6 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Add a Spouse/Partner for [Person Entered]</button></a>
                </div>
            </div>
            <div class="col-start-3 col-span-6 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">{Add a Child for [Person Entered]}</button></a>
                </div>
            </div>
            <div class="col-start-3 col-span-6 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Person Entry Form</button></a>
                </div>
            </div>
            <div class="col-start-3 col-span-6 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Person Entry Form</button></a>
                </div>
            </div>
            <div class="col-start-3 col-span-6 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-120 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Person Entry Form</button></a>
                </div>
            </div>
        </div>
    </x-slot>

</x-layout.guest>