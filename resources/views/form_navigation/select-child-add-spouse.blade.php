<x-layout.guest>

    <x-slot name="title">
        Select Spouse Entry
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Add a Child or Another Spouse/Partner</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">            
                <p class="px-3">Thank you for entering [Spouse of Original Person] into the system.  If [Original Person] and [First Spouse of Original Person] have one or more children, you may now like to add some brief details.</p>
                <p class="px-3"> To add a child please click on the button below:</p>
            </div>

            <div class="col-start-5 col-span-4 ">                
                <div class="mt-4 flex justify-center">
                    <a href="/form/enter-spouse"> <button class="w-52 h-16 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Add a Child</button></a>
                 </div>
            </div>
            <div class="col-start-2 col-span-10  ">
                 <p>Alternatively if there were no children from this relationship but another marriage you may now want to add a further spouse or partner:</p>
            </div>
            <div class="col-start-5 col-span-4 ">
                 <div class="mt-4 flex justify-center">
                    <a href="/form/enter-child"> <button class="w-52 h-16 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Add Another Spouse/Partner</button></a>
                 </div>
            </div>
            <div class="col-start-2 col-span-10 ... ">
                 <p>Otherwise click on "Family History" in the top right hand corner to get back to the Home page.</p>                 

            </div>
        </div>
    </x-slot>

</x-layout.guest>