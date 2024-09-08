<?php use Carbon\Carbon; ?>
@props(['person', 'spouse', 'marriage'])

     
    <input type="text" name="person_id" id="person_id" value="{{ $person->id }}" hidden>

    @error('person_id')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror

    <input type="text" name="spouse_id"  value="{{ $spouse->id}}"  hidden>

    @error('spouse_id')
        <p class="text-red-500 text-xs mt-1">{{$message}}</p>
    @enderror

    <div class="mt-8 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 underline decoration-solid font-semibold">Type of Relationship</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">            
            <label class="pl-2" for="partner_type"><span class="">Choose a relationship type: </span></label>
            <select name="partner_type">
                <option id="partner_type" value="Married">Married</option>
                <option id="partner_type" value="Civil Partner">Civil Partner</option>
                <option id="partner_type" value="Long term relationship">Long term relationship</option>
            </select>
        </div>         
    </div>

    <div class="mt-6 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 font-semibold underline decoration-solid" >Date of Marriage/ Civil Partnership/ Relationship Start</p>                
        </div>
        <div class="col-start-7 col-span-5 ...">
            <p class="pl-2 font-semibold underline decoration-solid" >Date of Divorce/ Civil Partnership/ Relationship End</p>
        </div>                           
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <label class="pl-2 italic text-sm" for="marriage_date" >(if only year known, use 1st Jan)</label>
            {{-- <p class="pl-4 italic"> Currently recorded date: <span class="font-semibold text-red-600"> {{date('d/m/Y', strtotime($marriage->marriage_date)) }} </span></p>
            <p class="pl-4 italic">Enter a changed date below: </p> --}}
            <input class="pl-4" type="date" name="marriage_date" class="" id="marriage_date" aria-describedby="Date of Marriage"value="{{ $marriage->marriage_date }}" > 
            
            @error('marriage_date')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>

        <div class="col-start-7 col-span-5 ...">
            <label class="px-2 italic text-sm" for="divorce_date" ><span class="">(if only year known, use 1st Jan)</label>
            {{-- <p class="pl-4 italic"> Currently recorded date: <span class="font-bold  text-red-600"> {{date('d/m/Y', strtotime($marriage->divorce_date)) }} </span></p>
            <p class="pl-4 italic">Enter a changed date below: </p> --}}
            <input class="pl-4" type="date" name="divorce_date" class="" id="divorce_date"  aria-describedby="Date of Divorce" value="{{ $marriage->divorce_date }}" >

            @error('divorce_date')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>    
        
    </div>

    <div class="mt-8 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 underline decoration-solid font-semibold">Marriage Location</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4"> 
        <div class="col-start-2 col-span-5 ">
            <input type="text" name="marriage_location" id="marriage_location" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Place of Marriage/Civil Partnership" aria-label="Place of Marriage/Civil Partnership" value=" {{$marriage->marriage_location}} ">

            @error('marriage_location')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>                      
    </div>

{{-- include Marriage Picture Uploads? --}} 
    
    <div class="mt-8 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <p class="pl-2 underline decoration-solid font-semibold">Sources</p>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <textarea class="w-full h-16 px-3 py-2 text-base text-gray-700 placeholder-gray-400 border rounded-lg focus:shadow-outline" rows="10" name="sources" id="sources" placeholder="Source information." aria-label="Source information" >{{$marriage->sources}}</textarea>

            @error('sources')
                <p class="text-red-500 text-xs mt-1">{{$message}}</p>
            @enderror
        </div>
        <div class="col-start-7 col-span-5 ..."> 
            <p class="w-full h-8 px-3 py-2 text-sm italic text-gray-700 border rounded-lg" rows="10" name="sources" aria-label="Sources">Please add here source citations, HTTP links ( 'url' ), and as many references as possible to source documents and relate them to each input field.  These include but are not limited to Birth/Marriage/Death Certificates, censuses, parish records, personal accounts etc.</p>                        
        </div>
    </div>
    
    

