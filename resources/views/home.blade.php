<x-layout.guest>

    <x-slot name="title">
        Home Page
    </x-slot>

    <x-slot name="heading">  {{--Relates to guest.blade.php(layout file) --}}
        @include('partials._header')
        
        
        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Welcome to our Family History Website</h1>
            <div class="mt-4">
                @include('partials._success-message')
                @include('partials._error-message')
                @include('partials._login-message')
                @include('partials._logout-message')
            </div>
        </div>   
    </x-slot>
    
    <x-slot name="content"> {{--Relates to guest.blade.php(layout file) --}}

        <div class="mt-4 grid grid-cols-6 gap-4">
            <div class="col-start-2 col-span-4 ...">

                <h2 class="text-xl font-bold mb-4">Purpose</h2>
                <p class="font-bold">The purpose of this site is to create a repository of our family history.</p> 
                <p class="my-3">It will provide us all with:</p> 
                <ul class="ml-16 list-disc">
                    <li class="font-semibold  text-green-600 italic py-2">A forum to which everyone can contribute their family knowledge;</li>
                    <li class="font-semibold  text-green-600 italic py-2">A shared record of our family;</li>
                    <li class="font-semibold  text-green-600 italic py-2">An information resource on the background and lives of our forebears.</li>
                </ul> 

                <h2 class="text-xl font-bold mt-8 mb-4">Contents of the Site</h2>
                <p class="">At the centre of the site is a relational database of current and historical family members.  Information is entered, updated and read through various interactive forms and charts:</p>
                <ul class="ml-16 list-disc">
                    <li class="my-3">To load details of an individual there is a Person Entry Form </li> 
                    <li class="my-3">This is linked to Spouse and Child Entry Forms, where one can enter related family members. </li>
                    <li class="my-3">There is a form to update the details of an individual, if more or updated information is available.</li>
                    <li class="my-3">Then to find out information on any family member or on complete family units, there is a Database Search Form. Use this to:</li>
                    <ul class="ml-5 list-none">
                        <li class="my-2">Find information about an individual and access any written biographical details or images lodged in the cloud.</li>
                        <li class="my-2">Find information on someone's immediate family (parents, spouse, children), which is in the form of a family chart, which links from family to family.</li>
                        <li class="my-2">See a complete family tree.</li>                        
                    </ul>
                    <p class="">Depending on the nature of the information sought, it is presented as a table, a document, an image, or a chart.</p>
                </ul> 

                <h2 class="text-xl font-bold mt-8 mb-4">Security [TBD further]</h2>
                <p class="">Especially for current members of the family, security is an important concern.  For this reason, set out here are some of the measures taken to secure our personal data:</p>

                <ul class="ml-16 list-disc">
                    <li class="my-3">This is a private site, only availabe to family members who are either known to, or have been vouched for, by another family member.</li> 
                    <li class="my-3">For known family members applying via the registration process, a personal password is issued after their application has been vetted.  Passwords are stored in the database in encrypted form. </li>
                    <li class="my-3">External data entry into the system is carefully sanitised using current best practice, to prevent SQL injection, cross-site scripting and other forms of attack.</li>
                    <li class="my-3">For new family members entered on the site, the details are confirmed by the administrator after entry.</li>
                    <li class="my-3">Updates to the details of existing people on the database are put in a buffer and reviewed before the details are loaded onto the system.</li>
                    <li class="my-3">Family members accessing the site cannot access the day and month of birth dates, or the address, email and telephone of other family members.  A person's contact details will only be revealed with their consent.  This involves a process, where a family member is asked if they wish to consent to a request to connect by another family member. </li>
                    <li class="my-3">The whole database is encrypted.</li>
                    <li class="my-3">The database is regularly backed up, everything can be quickly rebuilt from historical data.</li>    
                </ul> 
                <p>Details of the privacy policy, which expand on these points, can be found <a href="#" class="text-blue-500"> here <a>. To comply with GDPR (General Data Protection Regulation) on registration, I have asked you to give your consent to your details being stored.</p> <p class="mt-2"> For your part, <span class="font-bold italic">please ensure you do not share your password with anyone else</span> - other family members can easily obtain a password of their own by emailing the webmaster at the landing page to the site.  If you think your password has been compromised, please let me know immediately (via the <a href="/contact" class="text-blue-800 underline underline-offset-2 font-medium" >Contact</a>  page) and use the forgotten password procedure at the Login page to receive a new password.</p>
                <div class="mb-8"></div>

            </div>
        </div>
    </x-slot>
    
</x-layout.guest>