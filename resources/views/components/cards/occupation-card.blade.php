@props(['person'])

<div class=" mt-0 grid grid-cols-12 gap-4">
    <div class="col-start-2 col-span-10 ... ">            
        <p class="italic text-center mt-6 px-4">Please enter one or more occupations for <span class="font-bold">{{ $person->full_name }}</span>.</p>
    </div>
</div>

<form action="{{ route('occupations.store') }}" method="post" enctype="multipart/form-data"> 
    @csrf  
    
    <input type="text" name="person_id" id="person_id" value="{{ $person->id }}" hidden>
    
    <div id="occupation-container">
        {{-- OCCUPATION 1 --}}
        <div class=" mt-4 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-5 ...">
                <h2 class="text-2xl font-semibold">Occupation 1</h2>
                <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
            </div>
        </div>


        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ...">                       
                <input type="text" name="occupations[1][role]" id="role" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Role *" aria-label="Role" >
            </div>
            <div class="col-start-7 col-span-5 ...">
                <input type="text" name="occupations[1][organisation]" id="organisation" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Organisation" aria-label="Organisation" >
            </div> 
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-10">                       
                <textarea name="occupations[1][comments]" id="comments" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Comments" aria-label="Comments" ></textarea>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-12 gap-4">                    
            <div class="col-start-2 col-span-5 ..."> 
                <label class="px-2" for="start_date" >Start Date <span class="italic text-sm">(if known)</span></label>                      
                <input type="date" name="occupations[1][start_date]" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date in this occupation" >
            </div>
            <div class="col-start-2 col-span-5 ..."> 
                <label class="px-2" for="end_date" >End Date <span class="italic text-sm">(if known)</span></label>                      
                <input type="date" name="occupations[1][end_date]" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date in this occupation" >
            </div>
        </div>
        {{-- END OF OCCUPATION 1 --}}
    </div>           

    <div class="mt-10 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="text-base italic text-right me-8">Click here if you would like to add another occupation:</p>                         
        </div>
        <div class="col-start-7 col-span-5 ...">
            <a href="javascript:;" id="add-new-occupation" class="btn bg-khaki border-emerald-500 text-yellow-500 hover:text-yellow-200 font-semibold">Add an Occupation</a>
        </div>
    </div>    
    
    <div class="mt-10 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="text-base italic text-right me-8">Enter this/these occupations:</p>                         
        </div>
        <div class="col-start-7 col-span-5 ...">
            <button type="submit" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline">Submit</button>
        </div>
    </div>

</form>

<div class="mb-10"></div>