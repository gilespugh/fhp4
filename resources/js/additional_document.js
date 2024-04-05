let i = 2;
document.getElementById('add-new-document').onclick = function () {
    let template = `
        
            <div class="col-start-2 col-span-5 mt-4">
                <label class="pl-3" for="uploaded_file">Upload a document: </label>
                <input type="file" name="documents[${i}][uploaded_file]" id="uploaded_file">                
            </div>
                  
  `;

    let container = document.getElementById('document-container');
    let div = document.createElement('div');
    div.innerHTML = template;
    container.appendChild(div);

    i++;
   
}