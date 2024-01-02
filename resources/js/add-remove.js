type="module" // This should be included in a script tag for jQuery to work and to avoid an error in the browser’s JavaScript console like “Uncaught ReferenceError: $ is not defined”

// *** Need to remove deprecated jQuery code here ***

// Document
$(document).ready(function(){
    $(".btn-doc-add").click(function(){
        var inputHTML = $(".clone").html();
        $(".mainupload").after(inputHTML);
    })           
})

$("body").on("click", ".btn-doc-remove", function(){
        $(this).parents(".duplicate").remove();
})        

//Image
$(document).ready(function(){
    $(".btn-image-add").click(function(){
        var inputHTML = $(".imageclone").html();
        $(".imageupload").after(inputHTML);
    })           
})

$("body").on("click", ".btn-image-remove", function(){
        $(this).parents(".image_duplicate").remove();
})   