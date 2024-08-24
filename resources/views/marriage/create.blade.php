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

        @unless(count($person) == 0)

        <div class=" mt-0 grid grid-cols-12 gap-4">
            <div class="col-start-2 col-span-10 ">       
                <p class="italic text-center mt-6 px-4">The couple are <span class="font-bold"> {{  $person->first_name . ' ' . $person->last_name }}</span>  and <span class="font-bold"> {{ $spouse->first_name. ' ' . $spouse->last_name }}</span>. Please enter the details of their marriage / relationship below. </p>
            </div>
        </div>

        <form action="{{ route('marriage.store') }}" method="post" enctype="multipart/form-data"> 
            @csrf

            @foreach($person as $p)
                @foreach($spouse as $s)
                    <x-cards.marriage-card :person="$p" :spouse="$s"/>
                @endforeach
            @endforeach
  
        </form>

        @else
        <p>No people found</p>

        @endunless        

    </x-slot>

</x-layout.guest>