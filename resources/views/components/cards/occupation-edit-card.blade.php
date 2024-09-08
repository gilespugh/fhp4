@props(['occupation'])

<div class=" mt-4 grid grid-cols-12 gap-4">
    <div class="col-start-2 col-span-5 ...">
        <h2 class="text-2xl font-semibold">Occupation</h2>
        <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
    </div>
</div>

<div class="mt-4 grid grid-cols-12 gap-4">                    
    <div class="col-start-2 col-span-5 ...">
        <label for="role" class="px-2 font-semibold">Role <span class="text-red-500">*</span> </label>                      
        <input type="text" name="role" id="role" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Role *" aria-label="Role" value=" {{$occupation->role}} ">
    </div>
    <div class="col-start-7 col-span-5 ...">
        <label for="role" class="px-2 font-semibold">Organisation</label>
        <input type="text" name="organisation" id="organisation" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Organisation" aria-label="Organisation" value=" {{$occupation->organisation}} " >
    </div> 
</div>

<div class="mt-4 grid grid-cols-12 gap-4">                    
    <div class="col-start-2 col-span-10">
        <label for="comments" class="px-2 font-semibold">Comments</label>                       
        <textarea name="comments" id="comments" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Comments" aria-label="Comments" >{{$occupation->comments}}</textarea>
    </div>
</div>

<div class="mt-4 grid grid-cols-12 gap-4">                    
    <div class="col-start-2 col-span-5 ..."> 
        <label class="px-2 font-semibold" for="start_date" >Start Date <span class="italic text-sm">(if known)</span></label>                      
        {{-- <p class="px-4 italic"> Currently recorded date: <span class="font-bold  text-red-600"> {{date('d/m/Y', strtotime($occupation->start_date)) }} </span></p>
        <p class="px-4 italic">Enter a changed date below: </p>  --}}
        <input type="date" name="start_date" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date in this occupation" value="{{ $occupation->start_date }}" > 
    </div>

    <div class="col-start-2 col-span-5 ..."> 
        <label class="px-2 font-semibold" for="end_date" >End Date <span class="italic text-sm">(if known)</span></label>
        {{-- <p class="px-4 italic"> Currently recorded date: <span class="font-bold  text-red-600"> {{date('d/m/Y', strtotime($occupation->end_date)) }} </span></p>
        <p class="px-4 italic">Enter a changed date below: </p>                        --}}
        <input type="date" name="end_date" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date in this occupation" value="{{ $occupation->end_date }}" >         
    </div>
</div>