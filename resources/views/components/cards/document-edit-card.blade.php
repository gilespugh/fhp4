@props(['document'])

<div class="mt-4 grid grid-cols-12 gap-4">
    <div class="col-start-5 col-span-4 ms-16" id="document-container1">
        <label class="pl-3" for="doc_title">Title of the document: </label>    
        <input class="w-96 ml-3 px-2"  rows="2"  name="doc_title" id="doc_title" value="{{ $document->doc_title }}">

        @error('doc_title')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>

    <div class="col-start-5 col-span-4 ms-16" id="document-container2">
        <label class="pl-3" for="uploaded_file">Upload a document: (not editable)</label>
        <input type="file" name="uploaded_file" id="uploaded_file" value="{{ $document->uploaded_file_path }}" disabled>

        @error('uploaded_file')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>

    <div class="col-start-5 col-span-4 ms-16" id="document-container3">
        <label class="pl-3" for="doc_source">Source of the document: </label>
    
        <textarea class="w-96 ml-3 px-2"  rows="2"  name="doc_source" id="doc_source">{{ $document->doc_source }}</textarea>

        @error('doc_source')
            <p class="text-red-500 text-xs mt-1">{{$message}}</p>
        @enderror
    </div>
    
    {{-- <div class="col-start-7 col-span-5 mt-12">
        <a href="javascript:;" id="add-new-document" class="add-new-document"> <button type="button" class=" px-6 bg-khaki border-2 border-black text-yellow-500 hover:text-yellow-200 font-semibold text-sm rounded-full "> Add Another Document</button></a>
    </div>  --}}

</div>