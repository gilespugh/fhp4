<x-layout.guest>

    <x-slot name="title">
        Form Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Form for Entering a new Person to the Database</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-9 gap-4">
            <div class="col-start-3 col-span-4 ... ">            
                <p class="text-center px-4">Thank you for coming to the page to enter a family member into the system.When you have submitted the details we will ask you if you would also like to add some brief details of the person's spouse(s)/partners and any children.</p>
                <p> To proceed please click on the button below:</p>
            </div>

            <div class="col-start-3 col-span-4 ">
                <div class="mt-4 mx-32">
                   <a href="/form/enter-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Person Entry Form</button></a>
                </div>

                <p>Thank you for entering the details of [Name of Last Insert ID].  Do you now want to enter a spouse or partner?</p>

                <div class="mt-4 mx-32">
                    <a href="/form/enter-spouse"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Spouse Entry Form</button></a>
                 </div>

                 <p>Thank you for entering the details of [Name of lastInsertID], who was the spouse of [Name of original spouse accesses from lastInsertID ], did they have one or more children? If so please enter the first child's brief details by clicking below:</p>

                 <div class="mt-4 mx-32">
                    <a href="/form/enter-child"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">1st Child Entry Form</button></a>
                 </div>

                 <p>[Access from lastInsertID the name of the father and mother]</p>
                 <p>Thank, you.  Did [Name of father] and [Name of mother] have another child? If so please enter the second child's brief details by clicking below:</p>


                 <div class="mt-4 mx-32">
                    <a href="/form/update-person"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">2nd Child Entry Form</button></a>
                 </div>

                 <p>[Access from lastInsertID the name of the father and mother]</p>
                 <p>Did [Name of father] and [Name of mother] have another child? If so please enter the third child's brief details by clicking below:</p>

                 <div class="mt-4 mx-32">
                    <a href="/form/standard-search"> <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">3rd Child Entry Form</button></a>
                 </div>

            </div>
        </div>
    </x-slot>

    
</x-layout.guest>