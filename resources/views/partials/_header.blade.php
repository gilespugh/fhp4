<header>
    <div>
        <div class="bg-khaki">
          <nav class="flex flex-row">
            <div>
              <h1 class="text-yellow-500 hover:text-yellow-200 text-base sm:text-xl  md:text-2xl font-bold p-4">
                <a href="\home" class="flex justify-end">
                  Family History
                  <svg class="w-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                  </svg>

                </a>
              </h1>
            </div>
            <ul class="grid grid-col-12 text-lg text-beige_cream ml-4 pt-4">
              <div class="flex flex-row col-span-11">
              <li class=" ">
                <a href="/about" class="px-4 flex justify-end hover:text-yellow-50">
                  <span>About</span>
                  <svg class="w-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
                  </svg>
                  
                </a>
              </li>

              <li class="">
                <div class="w-32 px-0 flex justify-center relative group hover:text-yellow-50" >
                    <span>Enter</span>               
                    <div class="pt-2">
                      <svg class="w-4 ml-2"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 5.25 7.5 7.5 7.5-7.5m-15 6 7.5 7.5 7.5-7.5" />
                      </svg>
                    </div>                  

                  <ul class="items-center bg-green-300 text-xs mt-6 absolute invisible group-hover:visible w-auto">
                      <li><a class="px-4 py-2 block text-black " href="/people/create">Enter a Person</a></li>
                      <li><a class="px-4 py-2 block text-black " href="/addresses/search-id-create">Enter an Address</a></li>
                      <li><a class="px-4 py-2 block text-black " href="/occupations/search-id-create">Enter an Occupation</a></li>
                      <li><a class="px-4 py-2 block text-black " href="{{ route('searches.twoIds') }}">Enter a Marriage / Partnership</a></li>
                      <li><a class="px-4 py-2 block text-black " href="/documents/search-id-create">Enter a Document</a></li>
                      <li><a class="px-4 py-2 block text-black " href="/images/search-id-create">Enter an Image</a></li>                      
                  </ul>
              </li> 

              <li class="">
                <div class="w-32 px-0 flex justify-center relative group hover:text-yellow-50" >
                    <span>Update</span>               
                    <div class="pt-2">
                      <svg class="w-4 ml-2"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 5.25 7.5 7.5 7.5-7.5m-15 6 7.5 7.5 7.5-7.5" />
                      </svg>
                    </div>                  

                  <ul class="items-center bg-green-300 text-xs mt-6 absolute invisible group-hover:visible w-auto">
                      <li><a class="px-4 py-2 block text-black " href="/people/search-id">Update a Person</a></li>
                      <li><a class="px-4 py-2 block text-black " href="/addresses/search-id-edit">Update an Address</a></li>
                      <li><a class="px-4 py-2 block text-black " href="/occupations/search-id-edit">Update an Occupation</a></li>
                      <li><a class="px-4 py-2 block text-black" href="{{ route('searches.search-marriage-by-ids') }}"> Update a Marriage / Partnership</a></li>
                      <li><a class="px-4 py-2 block text-black " href="{{ route('people.parent_child') }}">Update Parent-Child relationships</a></li>
                  </ul>
              </li>

              <li class="">
                <div class="w-32 px-0 flex justify-center relative group hover:text-yellow-50" >
                  <a href="/forms" class="flex justify-end">
                    <span>Search</span>
               
                    <div class="pt-2">
                      <svg class="w-4 ml-2"  xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 5.25 7.5 7.5 7.5-7.5m-15 6 7.5 7.5 7.5-7.5" />
                      </svg>
                    </div>                  
                  </a>

                  <ul class="items-center bg-green-300 text-xs mt-6 absolute invisible group-hover:visible w-auto">
                      <li><a class="px-4 py-2 block text-black" href="/form_navigation/search-id">Find a Person</a></li>   
                      <li><a class="px-4 py-2 block text-red-400" href="/form_navigation/search-id">Find a Family</a></li>                     
                      <li><hr class="border-t mx-2 border-grey-light"></li>
                      <li><a class="px-4 py-2 block text-red-400 " href="/form_navigation/searches">Database Searches</a></li>
                  </ul>
              </li>

              <li>
                <a href="/contact" class="px-4 flex justify-end hover:text-yellow-50">                 
                  <span>Contact</span>
                  <svg class="w-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                  </svg>
                </a>
              </li>

              @if (Auth::user() && Auth::user()->isAdmin)
                <li class="">
                  <a href="{{ route('admin.dashboard') }}" class="px-4 flex justify-end hover:text-yellow-50">            
                    
                    <span>Admin Dashboard</span>
                    <svg class="w-4 ml-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                      <path stroke-linecap="round" stroke-linejoin="round" d="m7.875 14.25 1.214 1.942a2.25 2.25 0 0 0 1.908 1.058h2.006c.776 0 1.497-.4 1.908-1.058l1.214-1.942M2.41 9h4.636a2.25 2.25 0 0 1 1.872 1.002l.164.246a2.25 2.25 0 0 0 1.872 1.002h2.092a2.25 2.25 0 0 0 1.872-1.002l.164-.246A2.25 2.25 0 0 1 16.954 9h4.636M2.41 9a2.25 2.25 0 0 0-.16.832V12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 12V9.832c0-.287-.055-.57-.16-.832M2.41 9a2.25 2.25 0 0 1 .382-.632l3.285-3.832a2.25 2.25 0 0 1 1.708-.786h8.43c.657 0 1.281.287 1.709.786l3.284 3.832c.163.19.291.404.382.632M4.5 20.25h15A2.25 2.25 0 0 0 21.75 18v-2.625c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125V18a2.25 2.25 0 0 0 2.25 2.25Z" />
                    </svg>      
                  </a>
                </li>
              @endif

            </ul>
          </nav>

        </div>
    </div>
</header>

<div class="mt-4">
  @include('partials._reg-login')
</div>