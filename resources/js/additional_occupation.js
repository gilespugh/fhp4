let i = 2;
document.getElementById('add-new-occupation').onclick = function () {
    let template = `
        
    <div class=" mt-4 grid grid-cols-12 gap-4">
        <div class="col-start-2 col-span-5 ...">
            <h2 class="text-2xl font-semibold">Occupation ${i}: </h2>
            <p class="italic">Fields marked with <span class="text-red-500">*</span> are required</p>
        </div>
    </div>


    <div class="mt-4 grid grid-cols-12 gap-4">                    
        <div class="col-start-2 col-span-5 ...">                       
            <input type="text" name="occupations[${i}][role]" id="role" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Role *" aria-label="Role" >
        </div>
        <div class="col-start-7 col-span-5 ...">
            <input type="text" name="occupations[${i}][organisation]" id="organisation" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Organisation" aria-label="Role" >
        </div> 
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">                    
        <div class="col-start-2 col-span-11">                       
            <textarea name="occupations[${i}][comments]" id="comments" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" placeholder="Comments" aria-label="Comments" ></textarea>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-12 gap-4">                    
        <div class="col-start-2 col-span-5 ..."> 
            <label class="px-2" for="start_date" >Start Date <span class="italic text-sm">(if known)</span></label>                      
            <input type="date" name="occupations[${i}][start_date]" id="start_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="Start Date in this occupation" >
        </div>
        <div class="col-start-2 col-span-5 ..."> 
            <label class="px-2" for="end_date" >End Date <span class="italic text-sm">(if known)</span></label>                      
            <input type="date" name="occupations[${i}][end_date]" id="end_date" class="w-full h-7 px-3 text-base placeholder-gray-400 border rounded-lg hover:shadow-outline" aria-label="End Date in this occupation" >
        </div>
    </div> `;

    let container = document.getElementById('occupation-container');
    let div = document.createElement('div');
    div.innerHTML = template;
    container.appendChild(div);

    i++;
}