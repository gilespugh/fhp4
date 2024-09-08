<x-layout.guest>

    <x-slot name="title">  
        Marriage or Partnership
    </x-slot>


    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-10">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Create a Marriage / Civil Partnership / Long Term Relationship</h1>
        </div>   
    </x-slot>

    <x-slot name="content">

        @unless($spouse_A == null||$spouse_B == null)

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ">       
                <p class="italic text-center mt-6 px-4">The couple are <span class="font-bold"> {{  $spouse_A->first_name . ' ' . $spouse_A->last_name }}</span>  and <span class="font-bold"> {{ $spouse_B->first_name. ' ' . $spouse_B->last_name }}</span>. Please enter the details of their marriage / relationship below. </p>
            </div>
        </div>

        <form action="{{ route('marriage.store') }}" method="post" enctype="multipart/form-data"> 
            @csrf  
                    <x-cards.marriage-card :spouse_A="$spouse_A" :spouse_B="$spouse_B"/>                
        </form>

        @else
        <p>No people found</p>

        @endunless        

    </x-slot>

</x-layout.guest>