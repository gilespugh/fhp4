<x-layout.guest>

    <x-slot name="title">
        Edit a Marriage
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')

        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Edit a Marriage/Civil Partnership/ Long-term Relationship</h1>
        </div>

        <div class="mt-4 text-center text-xl">
            @include('partials._success-message')            
            @include('partials._error-message')
        </div>
    </x-slot>

    <x-slot name="content">
        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ... ">
                <p class="italic text-center mt-6 px-4">This page is to edit the details of a marriage or relationship. </p>
                <p class="italic text-center px-4"></p>
            </div>
        </div>

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ">       
                <p class="italic text-center mt-6 px-4">The couple are <span class="font-bold"> {{  $spouse_A->first_name . ' ' . $spouse_A->last_name }}</span>  and <span class="font-bold"> {{ $spouse_B->first_name. ' ' . $spouse_B->last_name }}</span>. Please edit the details of their marriage / relationship below. </p>
            </div>
        </div>
        
        <form action="{{ route('marriage.update', [$marriage->id]) }}" method="post" enctype="multipart/form-data"> 
            @csrf
            @method('PUT')

            <x-cards.marriage-edit-card :spouse_A="$spouse_A" :spouse_B="$spouse_B" :marriage="$marriage" />
            
            <div class="mt-10 grid grid-cols-12 gap-4">
                <div class="col-start-2 col-span-5 ...">
                    <p class="text-base ">Enter this marriage or partnership into the database by clicking Submit.  </p>                         
                </div>
                <div class="col-start-7 col-span-5 ...">
                    <button type="submit" name="" class="w-52 h-10 rounded-full py-2 px-3 uppercase text-xs font-bold hover:text-red-500 border-2  border-gray-950 cursor-pointer tracking-wider bg-green-400  focus:shadow-outline" >Submit</button>
                </div>
            </div>    
        </form>

    </x-slot>

    <div class="mb-10"></div>

</x-layout.guest>