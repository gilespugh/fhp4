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

                <p class="">As context for other family members, my name is Giles Pugh. I'm married to Beverley, am the son of Alastair and Sylvia and we have three children.  We are based in rural Kent, as is the family of my late uncle and aunt, Geoffrey and Wendy Pugh. </p> 

                <p class="mt-3">The site has been developed for two reasons.  First, to gather together details of our diverse and interesting family.  Second, to create a test bed for me to try out new software development techniques. </p>
                
                <p class="mt-3">If you have any suggestions for additional functionality or content on the site, do contact me via the <a href="/contact" class="text-blue-800 underline underline-offset-2 font-medium" >Contact</a> page.  The nature of programming is that some things can be done surprisingly easily and others take rather longer, so the speed of turnaround of agreed changes may be variable!  
                </p> 

                <p class="mt-3">It will be interesting to hear about the family in different locations, so do get in touch via the <a href="/contact" class="text-blue-800 underline underline-offset-2 font-medium" >Contact</a> page to let me know about you and your immediate family circle, and do register to add your details to the family record!</p>
                                        
            </div>
        </div>


    </x-slot>
    
</x-layout.guest>
 