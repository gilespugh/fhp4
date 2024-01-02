<div class="mainupload col">
    <label class="bg-primary text-light px-2" for="fileToUpload">Upload a document: </label>
    <input type="file" name="fileToUpload" id="fileToUpload">
    <button type="button" class="btn btn-success"> Add </button>
</div>

<div class="clone col" style="display: none">
    <div class="duplicate">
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

</x-slot>

