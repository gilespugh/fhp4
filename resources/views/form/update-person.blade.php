<x-layout.guest>
    <x-slot name="title">  
        Update Person
    </x-slot>

    <x-slot name="heading">
        @include('partials._header')
        
        <div class="text-center mt-5">
            <h1 class="text-base sm:text-xl  md:text-2xl lg:text-3xl font-bold">Update Person</h1>
        </div>   
    </x-slot>
    
    <x-slot name="content">
    
        <div class="standard">
            <h2>This is the form for updating a person's details</h2>

            <div class="mainupload col">
                <label class="bg-primary text-light px-2" for="fileToUpload">Upload a document: </label>
                <input type="file" name="fileToUpload" id="fileToUpload">
                <button type="button" class="btn btn-success"> Add </button>
            </div>
    
            <div class="clone col" style="display: none">
                <div class="dupicate">
                    <label class="bg-primary text-light px-2" for="fileToUpload">Upload a document: </label>
                    <input type="file" name="fileToUpload" id="fileToUpload">
                    <button type="button" class="btn btn-danger"> Remove </button>
                </div>
            </div>
    
    
            <script>
                $(document).ready(function(){
                    $(".btn-success").click(function(){
                        var inputHTML = $(".clone").html();
                        $(".mainupload").after(inputHTML);
                    })           
                });
    
                $("body").on("click", ".btn-danger", function(){
                    $(this).parents(".duplicate").remove();
                })
    
            </script>


        </div>
    
    
    </x-slot>
    
</x-layout.guest>