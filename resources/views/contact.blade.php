<x-layout.guest>

    <x-slot name="title">
        Contact Page
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center ">
            <h1 class="mt-10 text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Contact Page</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
        <div class="mt-4 grid grid-cols-6 gap-4">
            <div class="col-start-2 col-span-4 ...">
                <p class="mb-4">If you would like to contact me, please use the form below and I will respond I hope promptly.  If for any reason you don't hear from me, send me a text on +44 7530 287332.</p>

                <form action="/xxxx.php" class="space-y-4 text-gray-700">
                    
                    <div class="flex flex-wrap -mx-2 space-y-4 md:space-y-0">
                      <div class="w-full px-2 md:w-1/2">
                        <label class="block mb-1 font-semibold" for="first_name">First name</label>
                        <input class="w-full h-10 px-3 text-base placeholder-gray-600 border border-black rounded-lg focus:shadow-outline" type="text" name="first_name" id="first_name"/>
                      </div>
                      <div class="w-full px-2 md:w-1/2">
                        <label class="block mb-1 font-semibold" for="last_name">Last name</label>
                        <input class="w-full h-10 px-3 text-base placeholder-gray-600 border border-black rounded-lg focus:shadow-outline" type="text" name="last_name" id="last_name"/>
                      </div>
                    </div>
                    <div class="flex flex-wrap -mx-2 space-y-4 md:space-y-0">
                      <div class="w-full px-2 md:w-1/3">
                        <label class="block mb-1 font-semibold" for="email">Email</label>
                        <input class="w-full h-10 px-3 text-base placeholder-gray-600 border border-black rounded-lg focus:shadow-outline" type="email" name="email" id="email"/>
                      </div>
                      <div class="w-full px-2 md:w-1/3">
                        <label class="block mb-1 font-semibold" for="telephone">Telephone</label>
                        <input class="w-full h-10 px-3 text-base placeholder-gray-600 border border-black rounded-lg focus:shadow-outline" type="text" name="telephone" id="telephone"/>
                      </div>
                      
                    </div>
                    <div class="flex flex-wrap">
                        <div class="w-full">
                          <label class="block mb-1 font-semibold" for="message">Message</label>
                          <textarea class="w-full h-10 px-3 text-base placeholder-gray-600 border border-black rounded-lg focus:shadow-outline" name="message" id="message" rows="10" cols="30"></textarea>
                        </div>
                    </div>
                    
                    <button class="w-52 h-10 rounded-full py-2 px-3 uppercase text-sm font-bold hover:text-yellow-300 border border-black cursor-pointer tracking-wider bg-green-400  focus:shadow-outline"> <input type="submit" value="Submit"></button>
                  </form>

            </div>
        </div>
    </x-slot>
    
</x-layout.guest>