@props(['image'])

<div class="mt-4 grid grid-cols-12 gap-4">

    <div class="col-start-5 col-span-4 ms-16">
        <label class="pl-3" for="description"> Description of the image: </label>        
        <input type="text" class="w-96 ml-3 px-2"  name="description" id="description" value="{{ $image->description }}">

        @error('description')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    
    <div class="col-start-5 col-span-4 ms-16" id="image-container">
        <label class="pl-3" for="uploaded_image">Upload an image: (not editable)</label>
        <input type="file" name="uploaded_image" id="uploaded_image" value="{{ $image->uploaded_image_path }}" disabled>

        @error('uploaded_image')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>

    <div class="col-start-5 col-span-4 ms-16" id="image-container">
        <label class="pl-3" for="img_source">Source of the image: </label>

        <textarea class="w-96 ml-3 px-2"  rows="2"  name="img_source" id="img_source">{{ $image->description }}</textarea>

        @error('img_source')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    
    {{-- <div class="col-start-7 col-span-5 mt-12">
        <a href="javascript:;" id="add-new-image" class="add-new-image"> <button type="button" class=" px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold text-sm rounded-full "> Add Another Image</button></a>
    </div>             --}}

</div>