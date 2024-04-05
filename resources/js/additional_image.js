let i = 2;
document.getElementById('add-new-image').onclick = function () {
    let template = `
          
            <div class="col-start-2 col-span-5 mt-4 ">
                <label class="pl-3 me-5" for="uploaded_image">Upload an image: </label>
                <input type="file" name="images[${i}][uploaded_image]" id="uploaded_image"> 
            </div>

          `;

    let container = document.getElementById('image-container');
    let div = document.createElement('div');
    div.innerHTML = template;
    container.appendChild(div);

    i++
    console.log('Image parameter:' + i)
}