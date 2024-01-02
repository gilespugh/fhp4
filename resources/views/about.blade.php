<x-layout.guest>
    <x-slot name="title">  
        About
    </x-slot>
    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1>About Page!</h1>
        </div>    
    </x-slot>

    <x-slot name="content"> 

        <div class="standard">

            <div class="container">
                <div class="row">
                    <div class="col">
                        
                    </div>
                    <div class="col-10">
                            <p class="lead"><strong>The core purpose of this site is to provide a repository of our family history.</strong></p> 
                            <p class="">In the process it aims to meet a number of objectives:</p> 
                            <ul>
                                <li>To provide a forum to which everyone can contribute their family knowledge;</li>
                                <li>To provide an accessible shared record of current and past family;</li>
                                <li>To provide an interesting resource on who our forebears are and what they have done</li>
                            </ul> 
                            <p>The nature of programming is that some things can be done easily and others take a long time.  If you have any suggestions for additional functionality or content on the site, do contact me via the contacts section and I will investigate whether it can be scheduled.  
                            </p> 
                    </div>

                    <div class="col">                   
                    </div>
                </div>
            </div>

        </div>

    </x-slot>
    
</x-layout.guest>
 