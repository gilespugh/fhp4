<x-layout.guest>
    <x-slot name="title">  
        About
    </x-slot>
    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">About</h1>
        </div>    
    </x-slot>

    <x-slot name="content"> 

            <div class="mt-4 grid grid-cols-6 gap-4">
                <div class="col-start-2 col-span-4 ...">
                    <p class="lead"><strong>The core purpose of this site is to provide a repository of our family history.</strong></p> 
                            <p class="my-3">In the process it aims to meet a number of objectives:</p> 
                            <ul class="mx-3 list-disc">
                                <li>To provide a forum to which everyone can contribute their family knowledge;</li>
                                <li>To provide an accessible shared record of current and past family;</li>
                                <li>To provide an interesting resource on who our forebears are and what they have done</li>
                            </ul> 
                            <p class="mt-3">If you have any suggestions for additional functionality or content on the site, do contact me via the contacts section and I will investigate.  The nature of programming is that some things can be done easily and others take a long time, so turnaround time of agreed changes might be variable!  
                            </p> 

                            <h3 class="mt-4 text-xl">What one can do with the database</h3>
                            <div class="badge">
                                <svg class="inline-block w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                                </svg>
                                <span>Review Documents</span>
                            </div>

                </div>
            </div>
            
                    
            
                           
                            
                    

                    


    </x-slot>
    
</x-layout.guest>
 